<?php

namespace Tests\Feature;

use App\Livewire\DonationCheckout;
use App\Models\Campaign;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminSettingTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        $this->admin = User::where('email', 'admin@donaci.org')->first();
    }

    public function test_guest_cannot_access_settings(): void
    {
        $response = $this->get('/admin/settings');

        $response->assertRedirect('/admin/login');
    }

    public function test_admin_can_view_settings_page(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/settings');

        $response->assertStatus(200);
        $response->assertSee('Pengaturan Sistem');
        $response->assertSee('Mailketing API Token');
    }

    public function test_admin_can_update_settings(): void
    {
        $payload = [
            'institution_name' => 'Yayasan Peduli Insan',
            'institution_tagline' => 'Berbagi Kebaikan Tanpa Henti',
            'institution_phone' => '081122334455',
            'institution_email' => 'info@peduliinsan.org',
            'institution_address' => 'Jl. Merdeka No. 45, Bandung',
            'payment_method_mode' => 'both',
            'bsi_account_number' => '7123456789',
            'bsi_account_name' => 'Yayasan Peduli Insan',
            'bsi_bank_name' => 'Bank Syariah Indonesia (BSI)',
            'bsi_instruction' => 'Transfer tepat sesuai nominal donasi.',
            'bsi_whatsapp_confirmation' => '081234567890',
            'tripay_merchant_code' => 'T9999',
            'tripay_api_key' => 'TEST_TRIPAY_API_KEY_NEW',
            'tripay_private_key' => 'TEST_TRIPAY_PRIVATE_KEY_NEW',
            'tripay_mode' => 'sandbox',
            'mailketing_api_token' => 'MK_REAL_TOKEN_12345678',
            'mailketing_sender_email' => 'donasi@peduliinsan.org',
            'mailketing_list_id' => 'LIST-789',
        ];

        $response = $this->actingAs($this->admin)
            ->post('/admin/settings', $payload);

        $response->assertRedirect('/admin/settings');
        $response->assertSessionHas('success');

        $this->assertEquals('Yayasan Peduli Insan', Setting::get('institution_name'));
        $this->assertEquals('MK_REAL_TOKEN_12345678', Setting::get('mailketing_api_token'));
        $this->assertEquals('both', Setting::get('payment_method_mode'));
        $this->assertEquals('7123456789', Setting::get('bsi_account_number'));
    }

    public function test_admin_can_switch_payment_mode_to_manual_bsi(): void
    {
        $payload = [
            'institution_name' => 'Donaci Peduli Sesama',
            'payment_method_mode' => 'manual_bsi',
            'bsi_account_number' => '7199887766',
            'bsi_account_name' => 'Yayasan Donaci Peduli Ummat',
            'bsi_bank_name' => 'Bank Syariah Indonesia (BSI)',
            'tripay_merchant_code' => 'T9999',
            'tripay_api_key' => 'TEST_TRIPAY_KEY',
            'tripay_private_key' => 'TEST_PRIVATE_KEY',
            'tripay_mode' => 'sandbox',
            'mailketing_api_token' => 'TEST_TOKEN',
            'mailketing_sender_email' => 'donasi@donaci.org',
        ];

        $response = $this->actingAs($this->admin)
            ->post('/admin/settings', $payload);

        $response->assertRedirect('/admin/settings');
        $response->assertSessionHas('success');

        $this->assertEquals('manual_bsi', Setting::get('payment_method_mode'));
        $this->assertEquals('7199887766', Setting::get('bsi_account_number'));
    }

    public function test_admin_can_toggle_payment_methods_individually(): void
    {
        $payload = [
            'institution_name' => 'Donaci Peduli Sesama',
            'enable_tripay' => '1',
            'enable_manual_bsi' => '0',
            'bsi_account_number' => '7199887766',
            'bsi_account_name' => 'Yayasan Donaci Peduli Ummat',
            'bsi_bank_name' => 'Bank Syariah Indonesia (BSI)',
            'tripay_merchant_code' => 'T9999',
            'tripay_api_key' => 'TEST_TRIPAY_KEY',
            'tripay_private_key' => 'TEST_PRIVATE_KEY',
            'tripay_mode' => 'sandbox',
            'mailketing_api_token' => 'TEST_TOKEN',
            'mailketing_sender_email' => 'donasi@donaci.org',
        ];

        $response = $this->actingAs($this->admin)
            ->post('/admin/settings', $payload);

        $response->assertRedirect('/admin/settings');
        $this->assertEquals('1', Setting::get('enable_tripay'));
        $this->assertEquals('0', Setting::get('enable_manual_bsi'));
        $this->assertEquals('tripay', Setting::get('payment_method_mode'));

        // Toggle to BSI only
        $payload['enable_tripay'] = '0';
        $payload['enable_manual_bsi'] = '1';

        $response = $this->actingAs($this->admin)
            ->post('/admin/settings', $payload);

        $response->assertRedirect('/admin/settings');
        $this->assertEquals('0', Setting::get('enable_tripay'));
        $this->assertEquals('1', Setting::get('enable_manual_bsi'));
        $this->assertEquals('manual_bsi', Setting::get('payment_method_mode'));

        // Toggle both active
        $payload['enable_tripay'] = '1';
        $payload['enable_manual_bsi'] = '1';

        $response = $this->actingAs($this->admin)
            ->post('/admin/settings', $payload);

        $response->assertRedirect('/admin/settings');
        $this->assertEquals('1', Setting::get('enable_tripay'));
        $this->assertEquals('1', Setting::get('enable_manual_bsi'));
        $this->assertEquals('both', Setting::get('payment_method_mode'));

        // Both 0 triggers fallback to tripay
        $payload['enable_tripay'] = '0';
        $payload['enable_manual_bsi'] = '0';

        $response = $this->actingAs($this->admin)
            ->post('/admin/settings', $payload);

        $response->assertRedirect('/admin/settings');
        $this->assertEquals('1', Setting::get('enable_tripay'));
        $this->assertEquals('0', Setting::get('enable_manual_bsi'));
        $this->assertEquals('tripay', Setting::get('payment_method_mode'));
    }

    public function test_switching_payment_mode_in_admin_updates_donation_checkout_form(): void
    {
        $campaign = Campaign::first();

        // 1. Admin pilih Transfer Manual BSI
        $payloadBsi = [
            'institution_name' => 'Yayasan Donaci Peduli',
            'payment_method_mode' => 'manual_bsi',
            'bsi_account_number' => '7199887766',
            'bsi_account_name' => 'Yayasan Donaci Peduli',
            'bsi_bank_name' => 'Bank Syariah Indonesia (BSI)',
            'tripay_merchant_code' => 'T9999',
            'tripay_api_key' => 'DEV_TRIPAY_KEY',
            'tripay_private_key' => 'DEV_PRIVATE_KEY',
            'tripay_mode' => 'sandbox',
            'mailketing_api_token' => 'DEV_TOKEN',
            'mailketing_sender_email' => 'donasi@donaci.org',
        ];

        $response = $this->actingAs($this->admin)->post('/admin/settings', $payloadBsi);
        $response->assertRedirect('/admin/settings');
        $this->assertEquals('manual_bsi', Setting::get('payment_method_mode'));
        $this->assertEquals('0', Setting::get('enable_tripay'));
        $this->assertEquals('1', Setting::get('enable_manual_bsi'));

        // Form donasi langsung menampilkan hanya rekening BSI
        Livewire::test(DonationCheckout::class, ['campaign' => $campaign])
            ->assertSet('paymentMethodMode', 'manual_bsi')
            ->assertSet('paymentChannel', 'MANUAL_BSI')
            ->assertSet('feeAmount', 0)
            ->assertSee('Transfer Manual BSI')
            ->assertSet('bsiAccountName', 'Yayasan Donaci Peduli')
            ->assertDontSee('7199887766')
            ->assertDontSee('Virtual Account (6 Bank)');

        // 2. Sebaliknya, admin pilih Tripay
        $payloadTripay = array_merge($payloadBsi, [
            'payment_method_mode' => 'tripay',
        ]);

        $response = $this->actingAs($this->admin)->post('/admin/settings', $payloadTripay);
        $response->assertRedirect('/admin/settings');
        $this->assertEquals('tripay', Setting::get('payment_method_mode'));
        $this->assertEquals('1', Setting::get('enable_tripay'));
        $this->assertEquals('0', Setting::get('enable_manual_bsi'));

        // Form donasi langsung menampilkan metode Tripay dan menyembunyikan transfer BSI
        Livewire::test(DonationCheckout::class, ['campaign' => $campaign])
            ->assertSet('paymentMethodMode', 'tripay')
            ->assertSet('paymentChannel', 'QRIS')
            ->assertSeeHtml('QRIS & E-Wallet')
            ->assertSee('Virtual Account (6 Bank)')
            ->assertDontSee('Transfer Manual BSI');
    }

    public function test_admin_settings_default_to_unselected_payment_method_until_admin_chooses(): void
    {
        Setting::set('payment_method_mode', '', 'payment');
        Setting::set('enable_tripay', '0', 'payment');
        Setting::set('enable_manual_bsi', '0', 'payment');
        Setting::clearRuntimeCache();

        $response = $this->actingAs($this->admin)->get('/admin/settings');
        $response->assertOk();
        $response->assertSee('Belum Ada Metode Yang Dipilih');
        $response->assertSee('⚠️ Belum Dipilih');

        // Admin submit kosong tetap tersimpan kosong
        $payload = [
            'institution_name' => 'Donaci Peduli Sesama',
            'payment_method_mode' => '',
            'tripay_merchant_code' => 'T9999',
            'tripay_api_key' => 'TEST_TRIPAY_KEY',
            'tripay_private_key' => 'TEST_PRIVATE_KEY',
            'tripay_mode' => 'sandbox',
            'mailketing_api_token' => 'TEST_TOKEN',
            'mailketing_sender_email' => 'donasi@donaci.org',
        ];

        $res = $this->actingAs($this->admin)->post('/admin/settings', $payload);
        $res->assertRedirect('/admin/settings');
        $this->assertEquals('', Setting::get('payment_method_mode'));
        $this->assertEquals('0', Setting::get('enable_tripay'));
        $this->assertEquals('0', Setting::get('enable_manual_bsi'));

        // Admin memilih BSI
        $payload['payment_method_mode'] = 'manual_bsi';
        $res = $this->actingAs($this->admin)->post('/admin/settings', $payload);
        $res->assertRedirect('/admin/settings');
        $this->assertEquals('manual_bsi', Setting::get('payment_method_mode'));
        $this->assertEquals('0', Setting::get('enable_tripay'));
        $this->assertEquals('1', Setting::get('enable_manual_bsi'));
    }
}
