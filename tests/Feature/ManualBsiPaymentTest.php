<?php

namespace Tests\Feature;

use App\Livewire\DonationCheckout;
use App\Models\Campaign;
use App\Models\Donation;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Livewire\Livewire;
use Tests\TestCase;

class ManualBsiPaymentTest extends TestCase
{
    use RefreshDatabase;

    protected Campaign $campaign;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        $this->campaign = Campaign::first();
        $this->admin = User::where('email', 'admin@donaci.org')->first();

        Setting::set('bsi_account_number', '7123456789', 'payment');
        Setting::set('bsi_account_name', 'Yayasan Donaci Peduli Ummat', 'payment');
        Setting::set('bsi_bank_name', 'Bank Syariah Indonesia (BSI)', 'payment');
        Setting::set('bsi_instruction', 'Silakan transfer tepat sesuai nominal donasi ke rekening BSI di atas.', 'payment');
        Setting::set('bsi_whatsapp_confirmation', '081234567890', 'payment');
    }

    public function test_checkout_form_adapts_when_mode_is_both(): void
    {
        Setting::set('payment_method_mode', 'both', 'payment');

        Livewire::test(DonationCheckout::class, ['campaign' => $this->campaign])
            ->assertSee('BSI')
            ->assertSeeHtml('QRIS & E-Wallet')
            ->assertSee('Virtual Account (6 Bank)')
            ->assertSee('Gerai Minimarket')
            ->call('selectPaymentChannel', 'MANUAL_BSI')
            ->assertSet('feeAmount', 0)
            ->assertSet('paymentChannel', 'MANUAL_BSI');
    }

    public function test_checkout_form_adapts_when_mode_is_manual_bsi_only(): void
    {
        Setting::set('payment_method_mode', 'manual_bsi', 'payment');

        Livewire::test(DonationCheckout::class, ['campaign' => $this->campaign])
            ->assertSet('paymentChannel', 'MANUAL_BSI')
            ->assertSet('feeAmount', 0)
            ->assertSee('BSI')
            ->assertSee('Rekening Resmi Terverifikasi')
            ->assertDontSee('7123456789')
            ->assertDontSee('Virtual Account (6 Bank)');
    }

    public function test_checkout_form_adapts_when_mode_is_tripay_only(): void
    {
        Setting::set('payment_method_mode', 'tripay', 'payment');

        Livewire::test(DonationCheckout::class, ['campaign' => $this->campaign])
            ->assertSet('paymentChannel', 'QRIS')
            ->assertSeeHtml('QRIS & E-Wallet')
            ->assertSee('Virtual Account (6 Bank)')
            ->assertDontSee('Rekening Resmi Terverifikasi');
    }

    public function test_user_can_submit_manual_bsi_donation_with_zero_fee_and_unique_code(): void
    {
        Setting::set('payment_method_mode', 'both', 'payment');

        Livewire::test(DonationCheckout::class, ['campaign' => $this->campaign])
            ->set('amount', 75000)
            ->call('selectPaymentChannel', 'MANUAL_BSI')
            ->assertSet('uniqueCode', 0)
            ->assertSet('totalAmount', 75000)
            ->assertDontSee('Kode Unik')
            ->set('donorName', 'Fatimah Zahra')
            ->set('donorEmail', 'fatimah@gmail.com')
            ->set('donorPhone', '081298765432')
            ->set('prayerNote', 'Semoga berkah untuk sesama.')
            ->call('submitDonation')
            ->assertHasNoErrors()
            ->assertRedirect();

        $donation = Donation::where('donor_email', 'fatimah@gmail.com')->first();
        $this->assertNotNull($donation);
        $this->assertEquals('MANUAL_TRANSFER', $donation->payment_method);
        $this->assertEquals('MANUAL_BSI', $donation->payment_channel);
        $this->assertEquals(75000, $donation->donation_amount);
        $this->assertEquals(0, $donation->fee_amount);
        $this->assertGreaterThanOrEqual(101, $donation->unique_code);
        $this->assertLessThanOrEqual(999, $donation->unique_code);
        $this->assertEquals(75000 + $donation->unique_code, $donation->total_amount);
        $this->assertEquals('pending', $donation->payment_status);
        $this->assertEquals('7123456789', $donation->tripay_pay_code);
    }

    public function test_manual_bsi_generates_distinct_unique_codes_for_same_donation_amount(): void
    {
        Setting::set('payment_method_mode', 'manual_bsi', 'payment');

        // First donation with 50.000
        Livewire::test(DonationCheckout::class, ['campaign' => $this->campaign])
            ->set('amount', 50000)
            ->assertSet('uniqueCode', 0)
            ->assertSet('totalAmount', 50000)
            ->set('donorName', 'Donatur Pertama')
            ->set('donorEmail', 'pertama@example.com')
            ->call('submitDonation')
            ->assertHasNoErrors();

        $donation1 = Donation::where('donor_email', 'pertama@example.com')->first();
        $this->assertNotNull($donation1);

        // Second donation with same nominal 50.000
        Livewire::test(DonationCheckout::class, ['campaign' => $this->campaign])
            ->set('amount', 50000)
            ->assertSet('uniqueCode', 0)
            ->assertSet('totalAmount', 50000)
            ->set('donorName', 'Donatur Kedua')
            ->set('donorEmail', 'kedua@example.com')
            ->call('submitDonation')
            ->assertHasNoErrors();

        $donation2 = Donation::where('donor_email', 'kedua@example.com')->first();
        $this->assertNotNull($donation2);

        // Assert unique codes and total amounts are distinct
        $this->assertNotEquals($donation1->unique_code, $donation2->unique_code);
        $this->assertNotEquals($donation1->total_amount, $donation2->total_amount);
        $this->assertEquals(50000 + $donation1->unique_code, $donation1->total_amount);
        $this->assertEquals(50000 + $donation2->unique_code, $donation2->total_amount);
    }

    public function test_rekening_bsi_and_unique_code_only_revealed_after_donor_fills_data_and_confirms_payment(): void
    {
        Setting::set('payment_method_mode', 'manual_bsi', 'payment');
        Setting::set('bsi_account_number', '7123456789', 'payment');

        // 1. Initial form does not show bank account number or unique code
        $test = Livewire::test(DonationCheckout::class, ['campaign' => $this->campaign])
            ->assertSet('paymentChannel', 'MANUAL_BSI')
            ->assertSet('uniqueCode', 0)
            ->assertDontSee('7123456789')
            ->assertDontSee('Kode Unik');

        // 2. User tries to confirm without filling name and email -> fails validation
        $test->call('submitDonation')
            ->assertHasErrors(['donorName', 'donorEmail']);

        // 3. User fills in personal details and clicks 'Lanjutkan Pembayaran'
        $test->set('donorName', 'Muhammad Ihsan')
            ->set('donorEmail', 'ihsan@example.com')
            ->call('submitDonation')
            ->assertHasNoErrors()
            ->assertRedirect();

        $donation = Donation::where('donor_email', 'ihsan@example.com')->first();
        $this->assertNotNull($donation);
        $this->assertGreaterThanOrEqual(101, $donation->unique_code);

        // 4. Upon redirection to status page, official BSI account number and total transfer are revealed
        $response = $this->get(route('donation.status', $donation->invoice_number));
        $response->assertStatus(200);
        $response->assertSee('7123456789');
        $response->assertSee('Salin Nomor Rekening BSI');
        $response->assertSee('Salin Nominal Transfer');
        $response->assertSee('Kirim Bukti Transfer');
        $response->assertDontSee('Konfirmasi Bukti Transfer via WhatsApp');
    }

    public function test_donation_status_page_displays_bsi_rekening_and_proof_upload(): void
    {
        $donation = Donation::create([
            'invoice_number' => 'DNC-BSI-999',
            'campaign_id' => $this->campaign->id,
            'donor_name' => 'Fatimah Zahra',
            'donor_email' => 'fatimah@gmail.com',
            'donor_phone' => '081298765432',
            'donation_amount' => 100000,
            'fee_amount' => 0,
            'unique_code' => 345,
            'total_amount' => 100345,
            'payment_method' => 'MANUAL_TRANSFER',
            'payment_channel' => 'MANUAL_BSI',
            'payment_status' => 'pending',
            'tripay_pay_code' => '7123456789',
        ]);

        $response = $this->get(route('donation.status', $donation->invoice_number));

        $response->assertStatus(200);
        $response->assertSee('7123456789');
        $response->assertSee('Bank Syariah Indonesia (BSI)');
        $response->assertSee('Salin Nomor Rekening BSI');
        $response->assertSee('Salin Nominal Transfer');
        $response->assertSee('Kirim Bukti Transfer');
        $response->assertDontSee('Konfirmasi Bukti Transfer via WhatsApp');
    }

    public function test_donor_can_upload_transfer_proof_screenshot(): void
    {
        $donation = Donation::create([
            'invoice_number' => 'DNC-BSI-PROOF-1',
            'campaign_id' => $this->campaign->id,
            'donor_name' => 'Fatimah Zahra',
            'donor_email' => 'fatimah@gmail.com',
            'donor_phone' => '081298765432',
            'donation_amount' => 100000,
            'fee_amount' => 0,
            'unique_code' => 345,
            'total_amount' => 100345,
            'payment_method' => 'MANUAL_TRANSFER',
            'payment_channel' => 'MANUAL_BSI',
            'payment_status' => 'pending',
            'tripay_pay_code' => '7123456789',
        ]);

        $file = UploadedFile::fake()->image('bukti_transfer.jpg', 600, 800);

        $response = $this->post(route('donation.proof.upload', $donation->invoice_number), [
            'proof_image' => $file,
        ]);

        $response->assertRedirect(route('donation.status', $donation->invoice_number));
        $response->assertSessionHas('success');

        $donation->refresh();
        $this->assertNotNull($donation->proof_image);
        $this->assertNotNull($donation->proof_uploaded_at);
        $this->assertFileExists(public_path($donation->proof_image));

        // Status page should now display confirmation and remove payment transaction cards
        $statusView = $this->get(route('donation.status', $donation->invoice_number));
        $statusView->assertStatus(200);
        $statusView->assertSee('Bukti transfer berhasil dikirim! Admin yayasan akan segera memeriksa dan memverifikasi donasi Anda.');
        $statusView->assertDontSee('Salin Nominal Transfer');
        $statusView->assertDontSee('Salin Nomor Rekening BSI');

        // Clean up test file
        if (file_exists(public_path($donation->proof_image))) {
            unlink(public_path($donation->proof_image));
        }
    }

    public function test_admin_can_view_and_manually_confirm_bsi_payment(): void
    {
        $initialCollected = $this->campaign->collected_amount;

        $donation = Donation::create([
            'invoice_number' => 'DNC-BSI-100',
            'campaign_id' => $this->campaign->id,
            'donor_name' => 'Ahmad Fauzi',
            'donor_email' => 'fauzi@gmail.com',
            'donation_amount' => 150000,
            'fee_amount' => 0,
            'total_amount' => 150000,
            'payment_method' => 'MANUAL_TRANSFER',
            'payment_channel' => 'MANUAL_BSI',
            'payment_status' => 'pending',
            'tripay_pay_code' => '7123456789',
        ]);

        // Check in admin donations list
        $indexResponse = $this->actingAs($this->admin)->get(route('admin.donations.index'));
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('BSI');

        // Check in admin donation detail
        $showResponse = $this->actingAs($this->admin)->get(route('admin.donations.show', $donation->id));
        $showResponse->assertStatus(200);
        $showResponse->assertSee('Rincian Rekening BSI');
        $showResponse->assertSee('Konfirmasi Lunas Manual');

        // Admin confirms manual payment
        $confirmResponse = $this->actingAs($this->admin)->post(route('admin.donations.mark-paid', $donation->id));
        $confirmResponse->assertRedirect();

        $donation->refresh();
        $this->assertEquals('paid', $donation->payment_status);

        $this->campaign->refresh();
        $this->assertEquals($initialCollected + 150000, $this->campaign->collected_amount);
    }

    public function test_checkout_form_auto_updates_account_name_and_mode_when_admin_updates_setting(): void
    {
        Setting::set('payment_method_mode', 'both', 'payment');
        Setting::set('bsi_account_name', 'Nama Awal Rekening', 'payment');

        $component = Livewire::test(DonationCheckout::class, ['campaign' => $this->campaign])
            ->assertSet('bsiAccountName', 'Nama Awal Rekening');

        // Admin updates account name and mode
        Setting::set('bsi_account_name', 'Yayasan Berkah Abadi Makmur', 'payment');
        Setting::set('payment_method_mode', 'manual_bsi', 'payment');

        // Livewire auto-updates via loadSettings / poll
        $component->call('loadSettings')
            ->assertSet('bsiAccountName', 'Yayasan Berkah Abadi Makmur')
            ->assertSet('paymentMethodMode', 'manual_bsi')
            ->assertSet('paymentChannel', 'MANUAL_BSI');
    }

    public function test_admin_settings_page_shows_active_checklist_indicator_for_selected_payment_mode(): void
    {
        Setting::set('payment_method_mode', 'manual_bsi', 'payment');

        $response = $this->actingAs($this->admin)->get(route('admin.settings.index'));

        $response->assertStatus(200);
        $response->assertSee('Metode Pembayaran Yang Sedang Digunakan');
        $response->assertSee('Hanya BSI');
        $response->assertSee('✓ Checklist Aktif');
        $response->assertSee('AKTIF');
    }
}
