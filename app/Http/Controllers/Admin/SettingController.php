<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\MailketingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(MailketingService $mailketingService): View
    {
        $settings = [
            // Identitas Lembaga
            'institution_name' => Setting::get('institution_name', 'Donaci Peduli Sesama'),
            'institution_tagline' => Setting::get('institution_tagline', 'Platform Donasi Amanah, Transparan, & Sahabat Semua Usia'),
            'institution_phone' => Setting::get('institution_phone', '081234567890'),
            'institution_email' => Setting::get('institution_email', 'donasi@donaci.org'),
            'institution_address' => Setting::get('institution_address', 'Gedung Dakwah & Kemanusiaan Lt. 2, Jakarta'),

            // Tripay Gateway
            'tripay_merchant_code' => Setting::get('tripay_merchant_code', 'T0001'),
            'tripay_api_key' => Setting::get('tripay_api_key', 'DEV_TRIPAY_API_KEY'),
            'tripay_private_key' => Setting::get('tripay_private_key', 'DEV_TRIPAY_PRIVATE_KEY'),
            'tripay_mode' => Setting::get('tripay_mode', 'sandbox'),

            // Mode Pembayaran & Transfer Manual BSI
            'enable_tripay' => Setting::get('enable_tripay', in_array(Setting::get('payment_method_mode', ''), ['both', 'tripay']) ? '1' : '0'),
            'enable_manual_bsi' => Setting::get('enable_manual_bsi', in_array(Setting::get('payment_method_mode', ''), ['both', 'manual_bsi']) ? '1' : '0'),
            'payment_method_mode' => Setting::get('payment_method_mode', ''),
            'bsi_account_number' => Setting::get('bsi_account_number', '7123456789'),
            'bsi_account_name' => Setting::get('bsi_account_name', Setting::get('institution_name', 'Yayasan Donaci Peduli Ummat')),
            'bsi_bank_name' => Setting::get('bsi_bank_name', 'Bank Syariah Indonesia (BSI)'),
            'bsi_instruction' => Setting::get('bsi_instruction', 'Silakan transfer tepat sesuai nominal donasi ke rekening BSI di atas. Setelah transfer, konfirmasi otomatis akan diverifikasi oleh admin.'),
            'bsi_whatsapp_confirmation' => Setting::get('bsi_whatsapp_confirmation', Setting::get('institution_phone', '081234567890')),

            // Mailketing Gateway
            'mailketing_api_token' => Setting::get('mailketing_api_token', 'DEV_MAILKETING_TOKEN'),
            'mailketing_sender_email' => Setting::get('mailketing_sender_email', 'donasi@donaci.org'),
            'mailketing_list_id' => Setting::get('mailketing_list_id', ''),
        ];

        $isSimulatedMailketing = $mailketingService->isSimulatedToken();

        return view('admin.settings.index', compact('settings', 'isSimulatedMailketing'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            // Lembaga
            'institution_name' => 'required|string|max:150',
            'institution_tagline' => 'nullable|string|max:255',
            'institution_phone' => 'nullable|string|max:30',
            'institution_email' => 'nullable|email|max:150',
            'institution_address' => 'nullable|string|max:300',

            // Pilihan Metode Pembayaran (Tripay & BSI)
            'enable_tripay' => 'nullable|in:0,1',
            'enable_manual_bsi' => 'nullable|in:0,1',
            'payment_method_mode' => 'nullable|in:tripay,manual_bsi,both',

            // Data Rekening BSI
            'bsi_account_number' => 'nullable|string|max:50',
            'bsi_account_name' => 'nullable|string|max:150',
            'bsi_bank_name' => 'nullable|string|max:100',
            'bsi_instruction' => 'nullable|string|max:500',
            'bsi_whatsapp_confirmation' => 'nullable|string|max:30',

            // Tripay
            'tripay_merchant_code' => 'required|string|max:50',
            'tripay_api_key' => 'required|string|max:255',
            'tripay_private_key' => 'required|string|max:255',
            'tripay_mode' => 'required|in:sandbox,production',

            // Mailketing
            'mailketing_api_token' => 'required|string|max:255',
            'mailketing_sender_email' => 'required|email|max:150',
            'mailketing_list_id' => 'nullable|string|max:100',
        ]);

        if ($request->has('payment_method_mode')) {
            $mode = (string) $request->input('payment_method_mode');
            if (in_array($mode, ['both', 'tripay', 'manual_bsi'])) {
                $enableTripay = in_array($mode, ['both', 'tripay']) ? '1' : '0';
                $enableBsi = in_array($mode, ['both', 'manual_bsi']) ? '1' : '0';
                $paymentMethodMode = $mode;
            } else {
                // Belum ada yang dipilih oleh admin (default kosong)
                $enableTripay = '0';
                $enableBsi = '0';
                $paymentMethodMode = '';
            }
        } else {
            $enableTripay = $request->input('enable_tripay') === '1' ? '1' : '0';
            $enableBsi = $request->input('enable_manual_bsi') === '1' ? '1' : '0';

            // Minimal salah satu metode harus aktif jika hanya toggle individual yang dikirim
            if ($enableTripay === '0' && $enableBsi === '0') {
                $enableTripay = '1';
            }

            $paymentMethodMode = ($enableTripay === '1' && $enableBsi === '1') ? 'both' : ($enableTripay === '1' ? 'tripay' : 'manual_bsi');
        }

        Setting::set('enable_tripay', $enableTripay, 'payment');
        Setting::set('enable_manual_bsi', $enableBsi, 'payment');
        Setting::set('payment_method_mode', $paymentMethodMode, 'payment');

        unset($validated['enable_tripay'], $validated['enable_manual_bsi'], $validated['payment_method_mode']);

        foreach ($validated as $key => $value) {
            $group = 'general';
            if (str_starts_with($key, 'tripay_')) {
                $group = 'tripay';
            } elseif (str_starts_with($key, 'mailketing_')) {
                $group = 'mailketing';
            } elseif (str_starts_with($key, 'bsi_')) {
                $group = 'payment';
            }

            Setting::set($key, $value ?? '', $group);
        }

        Setting::clearRuntimeCache();
        Cache::flush();

        return redirect()->route('admin.settings.index')
            ->with('success', 'Konfigurasi sistem, metode pembayaran, dan integrasi API berhasil disimpan.');
    }

    public function testEmail(Request $request, MailketingService $mailketingService): RedirectResponse
    {
        $request->validate([
            'test_email' => 'required|email',
        ]);

        $result = $mailketingService->testSendEmail($request->input('test_email'));

        if ($result['success']) {
            return redirect()->route('admin.settings.index')
                ->with('success', $result['message']);
        }

        return redirect()->route('admin.settings.index')
            ->with('error', $result['message']);
    }
}
