<?php

namespace App\Services;

use App\Models\Donation;
use App\Models\Setting;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TripayService
{
    protected string $apiKey;

    protected string $privateKey;

    protected string $merchantCode;

    protected string $mode;

    protected string $baseUrl;

    public function __construct()
    {
        $this->apiKey = Setting::get('tripay_api_key', config('services.tripay.api_key', env('TRIPAY_API_KEY', 'DEV_TRIPAY_API_KEY')));
        $this->privateKey = Setting::get('tripay_private_key', config('services.tripay.private_key', env('TRIPAY_PRIVATE_KEY', 'DEV_TRIPAY_PRIVATE_KEY')));
        $this->merchantCode = Setting::get('tripay_merchant_code', config('services.tripay.merchant_code', env('TRIPAY_MERCHANT_CODE', 'T0001')));
        $this->mode = Setting::get('tripay_mode', config('services.tripay.mode', env('TRIPAY_MODE', 'sandbox')));

        $this->baseUrl = $this->mode === 'production'
            ? 'https://tripay.co.id/api'
            : 'https://tripay.co.id/api-sandbox';
    }

    /**
     * Daftar saluran pembayaran Tripay lengkap dikelompokkan berdasarkan kategori untuk dropdown
     */
    public function getGroupedChannels(): array
    {
        return [
            'QRIS (Sangat Direkomendasikan)' => [
                'QRIS' => [
                    'code' => 'QRIS',
                    'name' => 'QRIS (Semua Bank & Dompet Digital: GoPay, OVO, ShopeePay, BCA, dll)',
                    'fee_flat' => 750,
                    'fee_percent' => 0.7,
                    'icon' => 'qr-code',
                ],
                'QRIS2' => [
                    'code' => 'QRIS2',
                    'name' => 'QRIS (Semua Bank & Dompet Digital: GoPay, OVO, ShopeePay, BCA, dll)',
                    'fee_flat' => 750,
                    'fee_percent' => 0.7,
                    'icon' => 'qr-code',
                ],
            ],
            'Transfer Virtual Account Bank' => [
                'BCAVA' => [
                    'code' => 'BCAVA',
                    'name' => 'BCA Virtual Account',
                    'fee_flat' => 4500,
                    'fee_percent' => 0,
                    'icon' => 'banknotes',
                ],
                'MANDIRIVA' => [
                    'code' => 'MANDIRIVA',
                    'name' => 'Mandiri Virtual Account',
                    'fee_flat' => 4500,
                    'fee_percent' => 0,
                    'icon' => 'banknotes',
                ],
                'BRIVA' => [
                    'code' => 'BRIVA',
                    'name' => 'BRI Virtual Account',
                    'fee_flat' => 4500,
                    'fee_percent' => 0,
                    'icon' => 'banknotes',
                ],
                'BNIVA' => [
                    'code' => 'BNIVA',
                    'name' => 'BNI Virtual Account',
                    'fee_flat' => 4500,
                    'fee_percent' => 0,
                    'icon' => 'banknotes',
                ],
                'BSIVA' => [
                    'code' => 'BSIVA',
                    'name' => 'BSI (Bank Syariah Indonesia) Virtual Account',
                    'fee_flat' => 4500,
                    'fee_percent' => 0,
                    'icon' => 'banknotes',
                ],
                'PERMATAVA' => [
                    'code' => 'PERMATAVA',
                    'name' => 'Permata Bank Virtual Account',
                    'fee_flat' => 4500,
                    'fee_percent' => 0,
                    'icon' => 'banknotes',
                ],
            ],
            'Dompet Digital (E-Wallet)' => [
                'OVO' => [
                    'code' => 'OVO',
                    'name' => 'OVO',
                    'fee_flat' => 1000,
                    'fee_percent' => 1.5,
                    'icon' => 'wallet',
                ],
                'DANA' => [
                    'code' => 'DANA',
                    'name' => 'DANA',
                    'fee_flat' => 1000,
                    'fee_percent' => 1.5,
                    'icon' => 'wallet',
                ],
                'SHOPEEPAY' => [
                    'code' => 'SHOPEEPAY',
                    'name' => 'ShopeePay',
                    'fee_flat' => 1000,
                    'fee_percent' => 1.5,
                    'icon' => 'wallet',
                ],
            ],
            'Gerai Minimarket' => [
                'ALFAMART' => [
                    'code' => 'ALFAMART',
                    'name' => 'Alfamart / Alfamidi',
                    'fee_flat' => 3500,
                    'fee_percent' => 0,
                    'icon' => 'building-storefront',
                ],
                'INDOMARET' => [
                    'code' => 'INDOMARET',
                    'name' => 'Indomaret / Ceriamart',
                    'fee_flat' => 3500,
                    'fee_percent' => 0,
                    'icon' => 'building-storefront',
                ],
            ],
        ];
    }

    /**
     * Hitung biaya admin Tripay yang dibebankan kepada donatur
     */
    public function calculateFee(string $channelCode, float $amount): float
    {
        $channels = $this->getGroupedChannels();

        foreach ($channels as $category => $items) {
            if (isset($items[$channelCode])) {
                $channel = $items[$channelCode];
                $percentFee = ($amount * ($channel['fee_percent'] / 100));

                return round($channel['fee_flat'] + $percentFee);
            }
        }

        // Default flat fee jika channel belum terdaftar
        return 4000.0;
    }

    /**
     * Buat Transaksi Pembayaran Closed Payment ke Tripay
     */
    public function createClosedTransaction(Donation $donation): array
    {
        $merchantRef = $donation->invoice_number;
        $totalAmount = (int) round($donation->total_amount);

        // Buat Signature HMAC-SHA256
        $signature = hash_hmac('sha256', $this->merchantCode.$merchantRef.$totalAmount, $this->privateKey);

        $method = $donation->payment_channel;
        // Tripay menggunakan kode QRIS2 untuk pembayaran dinamis QRIS di sandbox & merchant terkini
        if ($method === 'QRIS') {
            $method = 'QRIS2';
        }

        $payload = [
            'method' => $method,
            'merchant_ref' => $merchantRef,
            'amount' => $totalAmount,
            'customer_name' => $donation->donor_name,
            'customer_email' => $donation->donor_email,
            'customer_phone' => $donation->donor_phone ?? '081234567890',
            'order_items' => [
                [
                    'sku' => 'DONATION-'.$donation->campaign_id,
                    'name' => 'Donasi: '.substr($donation->campaign->title, 0, 50),
                    'price' => (int) round($donation->donation_amount),
                    'quantity' => 1,
                ],
                [
                    'sku' => 'FEE-TRIPAY',
                    'name' => 'Biaya Layanan Pembayaran',
                    'price' => (int) round($donation->fee_amount),
                    'quantity' => 1,
                ],
            ],
            'return_url' => route('donation.status', ['invoice' => $donation->invoice_number]),
            'expired_time' => now()->addHours(24)->timestamp,
            'signature' => $signature,
        ];

        // Jika sedang running unit/feature tests atau API Key masih placeholder default, berikan simulasi response yang realistis
        if (app()->environment('testing') || $this->apiKey === 'DEV_TRIPAY_API_KEY' || empty($this->apiKey) || $this->apiKey === 'TEST_TRIPAY_API_KEY') {
            Log::info("Tripay Sandbox Simulation for invoice {$donation->invoice_number}");

            $qrString = '00020101021226600014ID.LINKAJA.WWW0118936009110022340763021520081223407630303UMI51440014ID.CO.QRIS.WWW0215ID10200234076340303UMI520458125303360540'.$totalAmount.'5802ID5911DONACI YAYASAN6007JAKARTA61051234062070703A016304D1B2';

            return [
                'success' => true,
                'reference' => 'TP-'.strtoupper(uniqid()),
                'pay_code' => $donation->payment_channel === 'QRIS' ? null : '88019'.rand(10000000, 99999999),
                'qr_url' => $donation->payment_channel === 'QRIS' ? 'https://api.qrserver.com/v1/create-qr-code/?size=350x350&data='.urlencode($qrString) : null,
                'pay_url' => null,
                'expired_time' => now()->addHours(24)->timestamp,
            ];
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer '.$this->apiKey,
            ])->post($this->baseUrl.'/transaction/create', $payload);

            if ($response->successful() && ($response->json('success') === true)) {
                $data = $response->json('data');

                return [
                    'success' => true,
                    'reference' => $data['reference'] ?? null,
                    'pay_code' => $data['pay_code'] ?? null,
                    'qr_url' => $data['qr_url'] ?? null,
                    'pay_url' => $data['checkout_url'] ?? $data['pay_url'] ?? null,
                    'expired_time' => $data['expired_time'] ?? now()->addHours(24)->timestamp,
                ];
            }

            $errorMessage = $response->json('message') ?? 'Gagal membuat transaksi di Tripay';
            if (str_contains($errorMessage, 'Payment channel is not enabled')) {
                $errorMessage = "Metode pembayaran {$donation->payment_channel} belum diaktifkan di dashboard Tripay Anda. Silakan pilih metode lain (seperti QRIS atau Virtual Account).";
            }
            Log::error('Tripay Create Transaction Error: '.$response->body());
            throw new Exception($errorMessage);
        } catch (Exception $e) {
            Log::error('Tripay Exception: '.$e->getMessage());
            throw $e;
        }
    }

    /**
     * Validasi Signature Webhook Callback Tripay
     */
    public function validateCallbackSignature(string $rawBody, ?string $callbackSignature): bool
    {
        if (empty($callbackSignature)) {
            return false;
        }

        $localSignature = hash_hmac('sha256', $rawBody, $this->privateKey);

        return hash_equals($localSignature, $callbackSignature);
    }
}
