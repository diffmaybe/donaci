<?php

namespace App\Livewire;

use App\Models\Campaign;
use App\Models\Donation;
use App\Models\Donor;
use App\Models\Setting;
use App\Services\MailketingService;
use App\Services\TripayService;
use Exception;
use Illuminate\Support\Str;
use Livewire\Component;

class DonationCheckout extends Component
{
    public Campaign $campaign;

    // Form inputs
    public int|float $amount = 50000;

    public string $customAmount = '';

    public string $paymentChannel = 'QRIS';

    public string $donorName = '';

    public string $donorEmail = '';

    public string $donorPhone = '';

    public bool $isAnonymous = false;

    public string $prayerNote = '';

    // Payment method mode: 'both', 'tripay', 'manual_bsi'
    public string $paymentMethodMode = 'both';

    public string $bsiAccountNumber = '';

    public string $bsiAccountName = '';

    public string $bsiBankName = 'Bank Syariah Indonesia (BSI)';

    public string $bsiInstruction = '';

    public string $bsiWhatsappConfirmation = '';

    // Calculated amounts
    public int $uniqueCode = 0;

    public float $feeAmount = 750;

    public float $totalAmount = 50750;

    // Preset donation nominals
    public array $presetAmounts = [25000, 50000, 100000, 250000, 500000, 1000000];

    // Grouped payment channels
    public array $groupedChannels = [];

    // UI state
    public bool $isSubmitting = false;

    public ?string $errorMessage = null;

    protected function rules(): array
    {
        return [
            'amount' => 'required|numeric|min:10000',
            'paymentChannel' => 'required|string',
            'donorName' => 'required|string|min:2|max:100',
            'donorEmail' => 'required|email|max:150',
            'donorPhone' => 'nullable|string|max:25',
            'prayerNote' => 'nullable|string|max:500',
            'isAnonymous' => 'boolean',
        ];
    }

    protected function messages(): array
    {
        return [
            'amount.required' => 'Silakan pilih atau masukkan nominal donasi.',
            'amount.min' => 'Nominal donasi minimal adalah Rp 10.000.',
            'donorName.required' => 'Nama lengkap wajib diisi untuk pencatatan amanah.',
            'donorEmail.required' => 'Email wajib diisi untuk pengiriman kuitansi dan bukti donasi resmi.',
            'donorEmail.email' => 'Format alamat email tidak valid.',
            'paymentChannel.required' => 'Silakan pilih cara pembayaran di menu pilihan.',
        ];
    }

    public function loadSettings(?TripayService $tripayService = null): void
    {
        Setting::clearRuntimeCache();

        $this->paymentMethodMode = Setting::get('payment_method_mode', 'both');
        $this->bsiAccountNumber = Setting::get('bsi_account_number', '7123456789');
        $this->bsiAccountName = Setting::get('bsi_account_name', Setting::get('institution_name', 'Yayasan Donaci Peduli Ummat'));
        $this->bsiBankName = Setting::get('bsi_bank_name', 'Bank Syariah Indonesia (BSI)');
        $this->bsiInstruction = Setting::get('bsi_instruction', 'Silakan transfer tepat sesuai nominal donasi ke rekening BSI di atas. Setelah transfer, konfirmasi otomatis akan diverifikasi oleh admin.');
        $this->bsiWhatsappConfirmation = Setting::get('bsi_whatsapp_confirmation', Setting::get('institution_phone', '081234567890'));

        if ($this->paymentMethodMode !== 'manual_bsi' && empty($this->groupedChannels) && $tripayService) {
            $this->groupedChannels = $tripayService->getGroupedChannels();
        }

        if ($this->paymentMethodMode === 'manual_bsi' && $this->paymentChannel !== 'MANUAL_BSI') {
            $this->paymentChannel = 'MANUAL_BSI';
            $this->uniqueCode = 0;
            $this->feeAmount = 0;
            $this->totalAmount = (float) $this->amount;
        } elseif ($this->paymentMethodMode === 'tripay' && $this->paymentChannel === 'MANUAL_BSI') {
            $this->paymentChannel = 'QRIS';
            $this->uniqueCode = 0;
            if ($tripayService) {
                $this->recalculateFee($tripayService);
            }
        }
    }

    public function hydrate(TripayService $tripayService): void
    {
        $this->loadSettings($tripayService);
    }

    public function mount(Campaign $campaign, TripayService $tripayService): void
    {
        $this->campaign = $campaign;
        $this->loadSettings($tripayService);

        // Jika donatur sedang login, otomatis isikan data profilnya agar donasi lebih cepat
        if (auth()->check()) {
            $user = auth()->user();
            if (empty($this->donorName)) {
                $this->donorName = (string) $user->name;
            }
            if (empty($this->donorEmail)) {
                $this->donorEmail = (string) $user->email;
            }
            if (empty($this->donorPhone) && ! empty($user->phone)) {
                $this->donorPhone = (string) $user->phone;
            }
        }

        if ($this->paymentMethodMode === 'manual_bsi') {
            $this->paymentChannel = 'MANUAL_BSI';
            $this->uniqueCode = 0;
            $this->feeAmount = 0;
            $this->totalAmount = (float) $this->amount;
        } else {
            $this->groupedChannels = $tripayService->getGroupedChannels();
            $this->paymentChannel = 'QRIS';
            $this->uniqueCode = 0;
            $this->recalculateFee($tripayService);
        }
    }

    public function selectPresetAmount(int $val, TripayService $tripayService): void
    {
        $this->amount = $val;
        $this->customAmount = '';
        $this->uniqueCode = 0;
        $this->recalculateFee($tripayService);
    }

    public function updatedCustomAmount(TripayService $tripayService): void
    {
        $clean = preg_replace('/[^0-9]/', '', $this->customAmount);
        if (! empty($clean) && (int) $clean > 0) {
            $this->amount = (int) $clean;
        }
        $this->uniqueCode = 0;
        $this->recalculateFee($tripayService);
    }

    public function updatedPaymentChannel(TripayService $tripayService): void
    {
        $this->recalculateFee($tripayService);
    }

    public function selectPaymentChannel(string $channelCode, TripayService $tripayService): void
    {
        $this->paymentChannel = $channelCode;
        $this->uniqueCode = 0;
        if ($channelCode === 'MANUAL_BSI') {
            $this->feeAmount = 0;
            $this->totalAmount = (float) $this->amount;
        } else {
            $this->recalculateFee($tripayService);
        }
    }

    public function getSelectedChannelDetails(): array
    {
        if ($this->paymentChannel === 'MANUAL_BSI') {
            return [
                'category' => 'Bank Syariah Indonesia',
                'channel' => [
                    'code' => 'MANUAL_BSI',
                    'name' => 'BSI',
                ],
            ];
        }

        foreach ($this->groupedChannels as $category => $channels) {
            if (isset($channels[$this->paymentChannel])) {
                return [
                    'category' => $category,
                    'channel' => $channels[$this->paymentChannel],
                ];
            }
        }

        return [
            'category' => 'Metode Pembayaran',
            'channel' => [
                'code' => $this->paymentChannel,
                'name' => $this->paymentChannel,
            ],
        ];
    }

    public function recalculateFee(TripayService $tripayService): void
    {
        $this->uniqueCode = 0;
        if ($this->paymentChannel === 'MANUAL_BSI') {
            $this->feeAmount = 0;
            $this->totalAmount = (float) $this->amount;

            return;
        }

        $this->feeAmount = $tripayService->calculateFee($this->paymentChannel, (float) $this->amount);
        $this->totalAmount = (float) $this->amount + $this->feeAmount;
    }

    public function submitDonation(TripayService $tripayService, MailketingService $mailketingService)
    {
        $this->errorMessage = null;

        // Periksa apakah program telah ditutup atau kedaluwarsa
        $this->campaign->checkAndCloseIfExpired();
        if ($this->campaign->status !== 'active' || $this->campaign->isExpired()) {
            $this->errorMessage = 'Mohon maaf, program donasi ini telah ditutup karena telah melewati batas waktu penggalangan dana.';

            return;
        }

        if (! empty($this->customAmount)) {
            $clean = preg_replace('/[^0-9]/', '', $this->customAmount);
            $this->amount = (int) $clean;
        }

        $this->loadSettings($tripayService);

        if ($this->paymentMethodMode === 'manual_bsi') {
            $this->paymentChannel = 'MANUAL_BSI';
            $this->uniqueCode = 0;
            $this->feeAmount = 0;
            $this->totalAmount = (float) $this->amount;
        } elseif ($this->paymentMethodMode === 'tripay' && $this->paymentChannel === 'MANUAL_BSI') {
            $this->paymentChannel = 'QRIS';
            $this->uniqueCode = 0;
            $this->recalculateFee($tripayService);
        }

        $this->validate();
        $this->isSubmitting = true;

        try {
            // Sinkronisasi data donor tanpa memaksa login akun (Direct Guest Checkout)
            $donor = Donor::firstOrCreate(
                ['email' => strtolower(trim($this->donorEmail))],
                [
                    'name' => trim($this->donorName),
                    'phone' => trim($this->donorPhone) ?: null,
                ]
            );

            // Generate nomor invoice resmi
            $invoiceNumber = 'DNC-'.date('Ymd').'-'.strtoupper(Str::random(5));

            // Jika donatur memilih Transfer Manual BSI
            if ($this->paymentChannel === 'MANUAL_BSI') {
                $uniqueCode = $this->uniqueCode > 0 ? $this->uniqueCode : Donation::generateUniqueCode($this->amount, 'MANUAL_BSI');
                $this->uniqueCode = $uniqueCode;
                $totalAmount = (float) $this->amount + $uniqueCode;

                $donation = Donation::create([
                    'invoice_number' => $invoiceNumber,
                    'campaign_id' => $this->campaign->id,
                    'donor_id' => $donor->id,
                    'donor_name' => trim($this->donorName),
                    'donor_email' => strtolower(trim($this->donorEmail)),
                    'donor_phone' => trim($this->donorPhone) ?: null,
                    'is_anonymous' => $this->isAnonymous,
                    'prayer_note' => trim($this->prayerNote) ?: null,
                    'donation_amount' => $this->amount,
                    'unique_code' => $uniqueCode,
                    'fee_amount' => 0,
                    'total_amount' => $totalAmount,
                    'payment_method' => 'MANUAL_TRANSFER',
                    'payment_channel' => 'MANUAL_BSI',
                    'payment_status' => 'pending',
                    'tripay_pay_code' => $this->bsiAccountNumber,
                    'expired_at' => now()->addDays(2),
                ]);

                // Kirim instruksi pembayaran via Mailketing
                try {
                    $mailketingService->sendPaymentInstruction($donation);
                } catch (Exception $e) {
                    // Abaikan error email jika gateway lambat
                }

                return redirect()->route('donation.status', ['invoice' => $donation->invoice_number]);
            }

            // Alur Pembayaran Otomatis Tripay
            $donation = Donation::create([
                'invoice_number' => $invoiceNumber,
                'campaign_id' => $this->campaign->id,
                'donor_id' => $donor->id,
                'donor_name' => trim($this->donorName),
                'donor_email' => strtolower(trim($this->donorEmail)),
                'donor_phone' => trim($this->donorPhone) ?: null,
                'is_anonymous' => $this->isAnonymous,
                'prayer_note' => trim($this->prayerNote) ?: null,
                'donation_amount' => $this->amount,
                'fee_amount' => $this->feeAmount,
                'total_amount' => $this->totalAmount,
                'payment_method' => 'TRIPAY',
                'payment_channel' => $this->paymentChannel,
                'payment_status' => 'pending',
                'expired_at' => now()->addHours(24),
            ]);

            // Request transaksi ke Tripay
            $tripayResult = $tripayService->createClosedTransaction($donation);

            $donation->update([
                'tripay_reference' => $tripayResult['reference'] ?? null,
                'tripay_pay_code' => $tripayResult['pay_code'] ?? null,
                'tripay_qr_url' => $tripayResult['qr_url'] ?? null,
                'tripay_pay_url' => $tripayResult['pay_url'] ?? null,
            ]);

            // Kirim instruksi pembayaran via Mailketing jika non-QRIS (misal VA / Alfamart)
            if ($this->paymentChannel !== 'QRIS') {
                try {
                    $mailketingService->sendPaymentInstruction($donation);
                } catch (Exception $e) {
                    // Jangan gagalkan checkout jika email gateway lambat
                }
            }

            return redirect()->route('donation.status', ['invoice' => $donation->invoice_number]);
        } catch (Exception $e) {
            $this->isSubmitting = false;
            $this->errorMessage = 'Mohon maaf, terjadi kendala saat memproses donasi: '.$e->getMessage();
        }
    }

    public function render(TripayService $tripayService)
    {
        $this->loadSettings($tripayService);

        return view('livewire.donation-checkout', [
            'selectedDetails' => $this->getSelectedChannelDetails(),
        ]);
    }
}
