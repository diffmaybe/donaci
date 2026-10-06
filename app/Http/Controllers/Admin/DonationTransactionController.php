<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Donation;
use App\Services\MailketingService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DonationTransactionController extends Controller
{
    public function index(Request $request): View
    {
        $query = Donation::with(['campaign', 'donor'])->latest();

        // Filter Pencarian (Invoice / Nama / Email)
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                    ->orWhere('donor_name', 'like', "%{$search}%")
                    ->orWhere('donor_email', 'like', "%{$search}%");
            });
        }

        // Filter Status Pembayaran
        if ($status = $request->input('status')) {
            $query->where('payment_status', $status);
        }

        // Filter Program Kampanye
        if ($campaignId = $request->input('campaign_id')) {
            $query->where('campaign_id', $campaignId);
        }

        // Filter Rentang Tanggal
        if ($dateFrom = $request->input('date_from')) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo = $request->input('date_to')) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        $donations = $query->paginate(15)->withQueryString();

        $campaigns = Campaign::select('id', 'title')->orderBy('title')->get();

        // Ringkasan nominal sesuai filter saat ini
        $filteredTotal = (clone $query)->where('payment_status', 'paid')->sum('donation_amount');

        return view('admin.donations.index', compact('donations', 'campaigns', 'filteredTotal'));
    }

    public function show(int $id): View
    {
        $donation = Donation::with(['campaign', 'donor', 'paymentLogs', 'emailLogs'])
            ->findOrFail($id);

        return view('admin.donations.show', compact('donation'));
    }

    /**
     * Konfirmasi Manual Donasi Menjadi Lunas (Verifikasi Pengurus)
     */
    public function markAsPaid(int $id, MailketingService $mailketingService): RedirectResponse
    {
        $donation = Donation::findOrFail($id);

        if ($donation->payment_status === 'paid') {
            return back()->with('info', 'Donasi ini sudah berstatus lunas sebelumnya.');
        }

        DB::transaction(function () use ($donation, $mailketingService) {
            $donation->update([
                'payment_status' => 'paid',
                'paid_at' => now(),
            ]);

            // Update dana program
            $donation->campaign->increment('collected_amount', $donation->donation_amount);
            $donation->campaign->increment('donor_count', 1);

            // Update profil donor
            if ($donation->donor) {
                $donation->donor->increment('total_donated', $donation->donation_amount);
                $donation->donor->increment('donation_count', 1);
            }

            // Kirim kuitansi resmi via Mailketing
            try {
                $mailketingService->sendDonationReceipt($donation);
            } catch (Exception $e) {
                // Jangan batalkan konfirmasi manual jika email gateway lambat
            }
        });

        return back()->with('success', "Transaksi {$donation->invoice_number} berhasil dikonfirmasi lunas secara manual.");
    }

    /**
     * Kirim Ulang Email Kuitansi Resmi ke Donatur
     */
    public function resendReceipt(int $id, MailketingService $mailketingService): RedirectResponse
    {
        $donation = Donation::findOrFail($id);

        if ($donation->payment_status !== 'paid') {
            return back()->with('error', 'Kuitansi hanya dapat dikirim untuk transaksi yang sudah lunas.');
        }

        try {
            $mailketingService->sendDonationReceipt($donation);

            return back()->with('success', "Email kuitansi resmi berhasil dikirim ulang ke {$donation->donor_email}.");
        } catch (Exception $e) {
            return back()->with('error', 'Gagal mengirim email: '.$e->getMessage());
        }
    }

    /**
     * Ekspor Data Transaksi Donasi ke format CSV untuk Pembukuan
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $query = Donation::with('campaign')->latest();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                    ->orWhere('donor_name', 'like', "%{$search}%")
                    ->orWhere('donor_email', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('payment_status', $status);
        }

        if ($campaignId = $request->input('campaign_id')) {
            $query->where('campaign_id', $campaignId);
        }

        $donations = $query->get();
        $fileName = 'Rekap-Donasi-Donaci-'.date('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($donations) {
            $file = fopen('php://output', 'w');

            // Header CSV (BOM untuk Excel Indonesia)
            fwrite($file, "\xEF\xBB\xBF");
            fputcsv($file, [
                'No. Invoice',
                'Tanggal Dibuat',
                'Tanggal Lunas',
                'Nama Donatur',
                'Status Nama',
                'Email',
                'No. WhatsApp',
                'Program Kampanye',
                'Kanal Bayar',
                'Nominal Donasi',
                'Biaya Admin',
                'Total Pembayaran',
                'Status Transaksi',
                'Ref Tripay',
                'Doa Donatur',
            ]);

            foreach ($donations as $d) {
                fputcsv($file, [
                    $d->invoice_number,
                    $d->created_at->format('Y-m-d H:i:s'),
                    $d->paid_at ? $d->paid_at->format('Y-m-d H:i:s') : '-',
                    $d->donor_name,
                    $d->is_anonymous ? 'Hamba Allah' : 'Publik',
                    $d->donor_email,
                    $d->donor_phone ?? '-',
                    $d->campaign->title ?? '-',
                    $d->payment_channel,
                    (float) $d->donation_amount,
                    (float) $d->fee_amount,
                    (float) $d->total_amount,
                    strtoupper($d->payment_status),
                    $d->tripay_reference ?? '-',
                    $d->prayer_note ?? '-',
                ]);
            }

            fclose($file);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ]);
    }
}
