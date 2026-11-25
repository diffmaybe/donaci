<?php

namespace App\Services;

use App\Models\CampaignUpdate;
use App\Models\Donation;
use App\Models\EmailLog;
use App\Models\Setting;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class MailketingService
{
    protected string $apiToken;

    protected string $listId;

    protected string $senderEmail;

    protected string $senderName;

    protected string $baseUrl;

    public function __construct()
    {
        $this->apiToken = Setting::get('mailketing_api_token', env('MAILKETING_API_TOKEN', 'DEV_MAILKETING_TOKEN'));
        $this->listId = Setting::get('mailketing_list_id', env('MAILKETING_LIST_ID', ''));
        $this->senderEmail = Setting::get('mailketing_sender_email', env('MAIL_FROM_ADDRESS', 'yakesma@insandermawan.id'));
        $this->senderName = Setting::get('institution_name', env('MAIL_FROM_NAME', 'Donaci - Yakesma Insan Dermawan'));
        $this->baseUrl = 'https://api.mailketing.co.id/api/v1';
    }

    /**
     * Kirim email instruksi pembayaran
     */
    public function sendPaymentInstruction(Donation $donation): bool
    {
        $subject = "[Instruksi Pembayaran] Donasi {$donation->invoice_number} - {$donation->campaign->title}";

        $htmlContent = view('emails.payment_instruction', [
            'donation' => $donation,
            'campaign' => $donation->campaign,
            'institutionName' => $this->senderName,
        ])->render();

        return $this->sendEmail(
            $donation->donor_email,
            $subject,
            $htmlContent,
            'payment_instruction',
            $donation->id
        );
    }

    /**
     * Kirim kuitansi resmi donasi sukses
     */
    public function sendDonationReceipt(Donation $donation): bool
    {
        $subject = "[Kuitansi Resmi] Terima Kasih Atas Donasi Anda: {$donation->invoice_number}";

        $htmlContent = view('emails.donation_receipt', [
            'donation' => $donation,
            'campaign' => $donation->campaign,
            'institutionName' => $this->senderName,
        ])->render();

        return $this->sendEmail(
            $donation->donor_email,
            $subject,
            $htmlContent,
            'donation_receipt',
            $donation->id
        );
    }

    /**
     * Kirim kabar penyaluran donasi ke para donatur kampanye
     */
    public function broadcastCampaignUpdate(CampaignUpdate $update): int
    {
        $campaign = $update->campaign;
        $donors = Donation::where('campaign_id', $campaign->id)
            ->where('payment_status', 'paid')
            ->distinct()
            ->pluck('donor_email');

        $sentCount = 0;
        $subject = "[Kabar Penyaluran] {$update->title} - {$campaign->title}";

        foreach ($donors as $email) {
            $htmlContent = view('emails.campaign_update', [
                'update' => $update,
                'campaign' => $campaign,
                'institutionName' => $this->senderName,
            ])->render();

            $success = $this->sendEmail(
                $email,
                $subject,
                $htmlContent,
                'campaign_update',
                null,
                $update->id
            );

            if ($success) {
                $sentCount++;
            }
        }

        $update->update(['is_email_notified' => true]);

        return $sentCount;
    }

    /**
     * Uji Kirim Email dari Panel Admin
     */
    public function testSendEmail(string $recipientEmail): array
    {
        $subject = '[Uji Coba Sistem] Tes Pengiriman Email Donaci Mailketing';
        $htmlContent = '
            <div style="font-family: Arial, sans-serif; padding: 20px; color: #0F172A; max-width: 600px; margin: 0 auto; border: 1px solid #E2E8F0; border-radius: 10px;">
                <h2 style="color: #0D6838; margin-top: 0;">Tes Pengiriman Email Berhasil!</h2>
                <p>Halo, ini adalah email uji coba dari sistem donasi <strong>'.htmlspecialchars($this->senderName).'</strong>.</p>
                <p>Jika Anda membaca email ini di inbox Anda, berarti integrasi API Mailketing dan domain pengirim telah terhubung dengan sempurna.</p>
                <div style="background-color: #F8FAFC; padding: 12px; border-radius: 6px; font-size: 13px; color: #64748B; margin: 20px 0;">
                    Pengirim: '.htmlspecialchars($this->senderEmail).'<br>
                    Waktu Kirim: '.now()->translatedFormat('d F Y H:i:s').' WIB
                </div>
                <hr style="border: 0; border-top: 1px solid #E2E8F0; margin: 20px 0;">
                <small style="color: #94A3B8;">&copy; '.date('Y').' '.htmlspecialchars($this->senderName).'. Sistem Donasi Donaci.</small>
            </div>
        ';

        if ($this->isSimulatedToken()) {
            $defaultMailer = config('mail.default');
            if ($defaultMailer && $defaultMailer !== 'log') {
                $sent = $this->sendEmail($recipientEmail, $subject, $htmlContent, 'test_email');
                if ($sent) {
                    return [
                        'success' => true,
                        'is_simulated' => false,
                        'message' => "Email uji coba berhasil dikirim ke {$recipientEmail} via SMTP fallback.",
                    ];
                }
            }

            return [
                'success' => false,
                'is_simulated' => true,
                'message' => 'Token API Mailketing saat ini masih bernilai dummy (DEV_MAILKETING_TOKEN). Silakan masukkan Token API asli di bawah ini atau konfigurasikan SMTP di .env.',
            ];
        }

        $sent = $this->sendEmail($recipientEmail, $subject, $htmlContent, 'test_email');

        if ($sent) {
            return [
                'success' => true,
                'is_simulated' => false,
                'message' => "Email uji coba berhasil dikirim ke {$recipientEmail}.",
            ];
        }

        $lastLog = EmailLog::where('recipient_email', $recipientEmail)->latest()->first();

        return [
            'success' => false,
            'is_simulated' => false,
            'message' => 'Gagal mengirim email: '.($lastLog?->error_message ?? 'Terjadi kendala pada gateway Mailketing'),
        ];
    }

    /**
     * Cek apakah token masih simulasi/kosong
     */
    public function isSimulatedToken(): bool
    {
        return empty($this->apiToken) || $this->apiToken === 'DEV_MAILKETING_TOKEN' || str_starts_with($this->apiToken, 'DEV_');
    }

    /**
     * Core pengiriman email via REST API Resmi Mailketing (x-www-form-urlencoded)
     */
    protected function sendEmail(
        string $recipientEmail,
        string $subject,
        string $htmlContent,
        string $emailType,
        ?int $donationId = null,
        ?int $campaignUpdateId = null
    ): bool {
        // Catat di log awal
        $emailLog = EmailLog::create([
            'donation_id' => $donationId,
            'campaign_update_id' => $campaignUpdateId,
            'recipient_email' => $recipientEmail,
            'email_type' => $emailType,
            'subject' => $subject,
            'delivery_status' => 'queued',
        ]);

        // Jika mode lokal/token placeholder, periksa apakah ada SMTP fallback atau jalankan simulasi
        if ($this->isSimulatedToken()) {
            $defaultMailer = config('mail.default');
            if ($defaultMailer && $defaultMailer !== 'log') {
                try {
                    Mail::html($htmlContent, function ($message) use ($recipientEmail, $subject) {
                        $message->to($recipientEmail)
                            ->subject($subject)
                            ->from($this->senderEmail, $this->senderName);
                    });

                    $emailLog->update([
                        'delivery_status' => 'sent',
                        'mailketing_message_id' => 'SMTP-'.uniqid(),
                    ]);

                    return true;
                } catch (Exception $e) {
                    Log::error('SMTP Fallback Error: '.$e->getMessage());
                    $emailLog->update([
                        'delivery_status' => 'failed',
                        'error_message' => 'SMTP Fallback Error: '.$e->getMessage(),
                    ]);

                    return false;
                }
            }

            Log::info("Mailketing Simulation Mode: Email '{$subject}' untuk {$recipientEmail} tidak dikirim ke internet karena API token masih bernilai dummy dan SMTP belum dikonfigurasi.");

            $emailLog->update([
                'delivery_status' => 'simulated',
                'error_message' => 'Mode Simulasi: Token API Mailketing masih bernilai dummy (DEV_MAILKETING_TOKEN). Masukkan Token API asli di Panel Admin > Pengaturan atau atur SMTP di .env.',
                'mailketing_message_id' => 'SIMULATED-'.uniqid(),
            ]);

            return true;
        }

        try {
            // Sesuai spesifikasi resmi Mailketing API:
            // 1. Coba endpoint v1 (POST https://api.mailketing.co.id/api/v1/send via x-www-form-urlencoded)
            $response = Http::asForm()->timeout(15)->post($this->baseUrl.'/send', [
                'api_token' => $this->apiToken,
                'from_name' => $this->senderName,
                'from_email' => $this->senderEmail,
                'recipient' => $recipientEmail,
                'subject' => $subject,
                'content' => $htmlContent,
            ]);

            // 2. Jika v1 mengembalikan 404, coba fallback ke v2 (JSON dengan Bearer header)
            if ($response->status() === 404) {
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer '.$this->apiToken,
                    'X-Api-Token' => $this->apiToken,
                    'Accept' => 'application/json',
                ])->timeout(15)->post('https://api.mailketing.co.id/api/v2/send', [
                    'from_name' => $this->senderName,
                    'from_email' => $this->senderEmail,
                    'recipient' => $recipientEmail,
                    'subject' => $subject,
                    'content' => $htmlContent,
                ]);
            }

            $body = $response->body();
            $jsonData = $response->json();

            // Mailketing mengembalikan response status HTTP 200 dengan status pesan
            if ($response->successful()) {
                // Periksa apakah ada pesan error spesifik dalam payload JSON
                if (isset($jsonData['status']) && in_array(strtolower($jsonData['status']), ['error', 'failed'])) {
                    $errorMessage = $jsonData['message'] ?? $body;
                    Log::error('Mailketing Rejected: '.$errorMessage);
                    $emailLog->update([
                        'delivery_status' => 'failed',
                        'error_message' => $errorMessage,
                    ]);

                    return false;
                }

                $messageId = $jsonData['message_id'] ?? $jsonData['data']['id'] ?? ('MK-'.uniqid());
                $emailLog->update([
                    'delivery_status' => 'sent',
                    'mailketing_message_id' => $messageId,
                ]);

                return true;
            }

            Log::error('Mailketing Send Error (HTTP '.$response->status().'): '.$body);
            $emailLog->update([
                'delivery_status' => 'failed',
                'error_message' => $body,
            ]);

            return false;
        } catch (Exception $e) {
            Log::error('Mailketing Exception: '.$e->getMessage());
            $emailLog->update([
                'delivery_status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);

            return false;
        }
    }
}
