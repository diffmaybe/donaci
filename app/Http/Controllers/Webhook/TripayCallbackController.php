<?php

namespace App\Http\Controllers\Webhook;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Models\PaymentLog;
use App\Services\MailketingService;
use App\Services\TripayService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TripayCallbackController extends Controller
{
    public function handle(
        Request $request,
        TripayService $tripayService,
        MailketingService $mailketingService
    ): JsonResponse {
        $rawJson = $request->getContent();
        $signature = $request->header('X-Callback-Signature');

        // Validasi signature
        if (! $tripayService->validateCallbackSignature($rawJson, $signature)) {
            Log::warning('Tripay Webhook: Invalid Signature', [
                'ip' => $request->ip(),
                'signature' => $signature,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Invalid signature',
            ], 403);
        }

        $data = json_decode($rawJson, true);
        if (! $data) {
            return response()->json(['success' => false, 'message' => 'Invalid JSON payload'], 400);
        }

        $merchantRef = $data['merchant_ref'] ?? null;
        $status = strtoupper($data['status'] ?? '');

        // Cari transaksi donasi
        $donation = Donation::where('invoice_number', $merchantRef)->first();

        // Rekam payment log
        PaymentLog::create([
            'donation_id' => $donation?->id,
            'event_type' => 'tripay.callback',
            'payload' => $data,
            'ip_address' => $request->ip(),
            'status_code' => 200,
        ]);

        if (! $donation) {
            return response()->json(['success' => false, 'message' => 'Invoice not found'], 404);
        }

        // Tangani status
        if ($status === 'PAID') {
            if ($donation->payment_status !== 'paid') {
                DB::transaction(function () use ($donation, $mailketingService) {
                    $donation->update([
                        'payment_status' => 'paid',
                        'paid_at' => now(),
                    ]);

                    // Tambahkan saldo kampanye murni donasi
                    $donation->campaign->increment('collected_amount', $donation->donation_amount);
                    $donation->campaign->increment('donor_count', 1);

                    // Update profil agregat donor
                    if ($donation->donor) {
                        $donation->donor->increment('total_donated', $donation->donation_amount);
                        $donation->donor->increment('donation_count', 1);
                    }

                    // Kirim kuitansi resmi via Mailketing
                    try {
                        $mailketingService->sendDonationReceipt($donation);
                    } catch (Exception $e) {
                        Log::error('Mailketing receipt trigger failed: '.$e->getMessage());
                    }
                });
            }
        } elseif ($status === 'EXPIRED') {
            if ($donation->payment_status === 'pending') {
                $donation->update(['payment_status' => 'expired']);
            }
        } elseif ($status === 'FAILED') {
            if ($donation->payment_status === 'pending') {
                $donation->update(['payment_status' => 'failed']);
            }
        }

        return response()->json(['success' => true]);
    }
}
