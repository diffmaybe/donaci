<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            ['key' => 'institution_name', 'value' => 'Yayasan Donaci Peduli Ummat', 'group' => 'general'],
            ['key' => 'institution_tagline', 'value' => 'Donasi Amanah, Transparan, & Sahabat Semua Usia', 'group' => 'general'],
            ['key' => 'institution_phone', 'value' => '081234567890', 'group' => 'general'],
            ['key' => 'institution_email', 'value' => 'amanah@donaci.org', 'group' => 'general'],
            ['key' => 'institution_address', 'value' => 'Gedung Dakwah & Kemanusiaan Lt. 2, Jl. Kebaikan No. 10, Jakarta', 'group' => 'general'],
            ['key' => 'tripay_merchant_code', 'value' => 'T39430', 'group' => 'tripay'],
            ['key' => 'tripay_api_key', 'value' => 'DEV-KTItaLxH6EY0VqEkbWrPFgkM8yunO9Btd7bMmNMi', 'group' => 'tripay'],
            ['key' => 'tripay_private_key', 'value' => 'yNQJm-Ozybz-wRDDa-ncqiY-PZ280', 'group' => 'tripay'],
            ['key' => 'tripay_mode', 'value' => 'sandbox', 'group' => 'tripay'],
            ['key' => 'mailketing_api_token', 'value' => 'DEV_MAILKETING_TOKEN', 'group' => 'mailketing'],
            ['key' => 'mailketing_sender_email', 'value' => 'donasi@donaci.org', 'group' => 'mailketing'],
            ['key' => 'enable_tripay', 'value' => '0', 'group' => 'payment'],
            ['key' => 'enable_manual_bsi', 'value' => '0', 'group' => 'payment'],
            ['key' => 'payment_method_mode', 'value' => '', 'group' => 'payment'],
            ['key' => 'bsi_account_number', 'value' => '7123456789', 'group' => 'payment'],
            ['key' => 'bsi_account_name', 'value' => 'Yayasan Donaci Peduli Ummat', 'group' => 'payment'],
            ['key' => 'bsi_bank_name', 'value' => 'Bank Syariah Indonesia (BSI)', 'group' => 'payment'],
            ['key' => 'bsi_instruction', 'value' => 'Silakan transfer tepat sesuai nominal donasi ke rekening BSI di atas. Setelah transfer, konfirmasi otomatis akan diverifikasi oleh admin.', 'group' => 'payment'],
            ['key' => 'bsi_whatsapp_confirmation', 'value' => '081234567890', 'group' => 'payment'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                ['value' => $setting['value'], 'group' => $setting['group']]
            );
        }
    }
}
