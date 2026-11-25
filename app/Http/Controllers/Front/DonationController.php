<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Models\Setting;
use App\Services\MailketingService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DonationController extends Controller
{
    public function status(string $invoice): View
    {
        $donation = Donation::with('campaign')
            ->where('invoice_number', $invoice)
            ->firstOrFail();

        $institutionName = Setting::get('institution_name', 'Yakesma Riau');
        $bsiAccountNumber = Setting::get('bsi_account_number', '7123456789');
        $bsiAccountName = Setting::get('bsi_account_name', $institutionName);
        $bsiBankName = Setting::get('bsi_bank_name', 'Bank Syariah Indonesia (BSI)');
        $bsiInstruction = Setting::get('bsi_instruction', '');
        $bsiWhatsappConfirmation = Setting::get('bsi_whatsapp_confirmation', Setting::get('institution_phone', '081234567890'));

        return view('front.donation_status', compact(
            'donation',
            'institutionName',
            'bsiAccountNumber',
            'bsiAccountName',
            'bsiBankName',
            'bsiInstruction',
            'bsiWhatsappConfirmation'
        ));
    }

    public function receiptDownload(string $invoice): Response
    {
        $donation = Donation::with('campaign')
            ->where('invoice_number', $invoice)
            ->firstOrFail();

        $institutionName = Setting::get('institution_name', 'Donaci Peduli Sesama');

        $pdf = Pdf::loadView('pdf.receipt', compact('donation', 'institutionName'));

        return $pdf->download("Kuitansi-Donasi-{$donation->invoice_number}.pdf");
    }

    /**
     * Endpoint Simulasi Bayar Khusus Lingkungan Dev / Sandbox
     */
    public function simulatePaid(string $invoice, MailketingService $mailketingService): RedirectResponse
    {
        $donation = Donation::where('invoice_number', $invoice)->firstOrFail();

        if ($donation->payment_status !== 'paid') {
            DB::transaction(function () use ($donation, $mailketingService) {
                $donation->update([
                    'payment_status' => 'paid',
                    'paid_at' => now(),
                ]);

                // Update saldo kampanye (murni donasi tanpa fee)
                $donation->campaign->increment('collected_amount', $donation->donation_amount);
                $donation->campaign->increment('donor_count', 1);

                // Update data agregat donatur
                if ($donation->donor) {
                    $donation->donor->increment('total_donated', $donation->donation_amount);
                    $donation->donor->increment('donation_count', 1);
                }

                // Kirim email kuitansi resmi via Mailketing
                try {
                    $mailketingService->sendDonationReceipt($donation);
                } catch (\Exception $e) {
                    // Ignore email error in simulation
                }
            });
        }

        return redirect()->route('donation.status', ['invoice' => $invoice])
            ->with('success', 'Simulasi pembayaran sukses! Status donasi telah menjadi LUNAS dan kuitansi telah diterbitkan.');
    }

    /**
     * Unggah bukti transfer screenshot oleh donatur
     */
    public function uploadProof(Request $request, string $invoice): RedirectResponse
    {
        $donation = Donation::where('invoice_number', $invoice)->firstOrFail();

        $request->validate([
            'proof_image' => 'required|image|mimes:jpeg,png,jpg,webp,heic|max:5120',
        ], [
            'proof_image.required' => 'Pilih file foto atau screenshot bukti transfer terlebih dahulu.',
            'proof_image.image' => 'File bukti transfer harus berupa gambar (JPG, PNG, atau WEBP).',
            'proof_image.max' => 'Ukuran file bukti transfer maksimal 5 MB.',
        ]);

        if ($request->hasFile('proof_image')) {
            $file = $request->file('proof_image');
            $uploadDir = public_path('uploads/proofs');
            if (! file_exists($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $filename = 'proof_'.$donation->invoice_number.'_'.time().'.'.$file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);

            $donation->update([
                'proof_image' => 'uploads/proofs/'.$filename,
                'proof_uploaded_at' => now(),
            ]);
        }

        return redirect()->route('donation.status', ['invoice' => $invoice])
            ->with('success', 'Bukti transfer berhasil dikirim! Admin yayasan akan segera memeriksa dan memverifikasi donasi Anda.');
    }
}
