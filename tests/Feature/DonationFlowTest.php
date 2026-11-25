<?php

namespace Tests\Feature;

use App\Livewire\DonationCheckout;
use App\Models\Campaign;
use App\Models\Donation;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class DonationFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_homepage_loads_successfully_with_campaigns(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Donaci');
        $response->assertSee('Pilih Program Donasi');
    }

    public function test_campaign_detail_page_loads_with_information_and_donation_button(): void
    {
        $campaign = Campaign::first();

        $response = $this->get(route('campaign.show', $campaign->slug));

        $response->assertStatus(200);
        $response->assertSee($campaign->title);
        $response->assertSee('Donasi Sekarang');
        $response->assertSee('Kisah Lengkap');
        $response->assertSee(route('campaign.donate', $campaign->slug));
    }

    public function test_campaign_donation_page_loads_with_livewire_checkout_form(): void
    {
        $campaign = Campaign::first();

        $response = $this->get(route('campaign.donate', $campaign->slug));

        $response->assertStatus(200);
        $response->assertSee($campaign->title);
        $response->assertSee('Formulir Donasi');
        $response->assertSee('Kembali ke Informasi Program');
    }

    public function test_donation_checkout_livewire_component_calculates_fee_and_creates_donation(): void
    {
        $campaign = Campaign::first();

        Livewire::test(DonationCheckout::class, ['campaign' => $campaign])
            ->set('amount', 100000)
            ->set('paymentChannel', 'QRIS')
            ->set('donorName', 'H. Sulaiman')
            ->set('donorEmail', 'sulaiman@gmail.com')
            ->set('donorPhone', '08123456789')
            ->set('prayerNote', 'Semoga menjadi amal jariyah.')
            ->call('submitDonation')
            ->assertHasNoErrors()
            ->assertRedirect();

        $this->assertDatabaseHas('donations', [
            'campaign_id' => $campaign->id,
            'donor_name' => 'H. Sulaiman',
            'donor_email' => 'sulaiman@gmail.com',
            'donation_amount' => 100000,
            'payment_status' => 'pending',
            'payment_channel' => 'QRIS',
        ]);
    }

    public function test_donation_status_page_shows_instructions_and_payment_details(): void
    {
        $donation = Donation::first();

        $response = $this->get(route('donation.status', $donation->invoice_number));

        $response->assertStatus(200);
        $response->assertSee($donation->invoice_number);
    }

    public function test_tripay_webhook_updates_donation_to_paid_and_increments_campaign(): void
    {
        $campaign = Campaign::first();
        $initialCollected = $campaign->collected_amount;

        $donation = Donation::create([
            'invoice_number' => 'DNC-TEST-001',
            'campaign_id' => $campaign->id,
            'donor_name' => 'Donatur Uji',
            'donor_email' => 'uji@donaci.org',
            'donation_amount' => 50000,
            'fee_amount' => 750,
            'total_amount' => 50750,
            'payment_channel' => 'QRIS',
            'payment_status' => 'pending',
        ]);

        $privateKey = Setting::get('tripay_private_key', 'DEV_TRIPAY_PRIVATE_KEY');

        $payload = [
            'merchant_ref' => 'DNC-TEST-001',
            'status' => 'PAID',
            'reference' => 'TP-REF-12345',
            'total_amount' => 50750,
        ];

        $rawJson = json_encode($payload);
        $signature = hash_hmac('sha256', $rawJson, $privateKey);

        $response = $this->withHeaders([
            'X-Callback-Signature' => $signature,
        ])->postJson(route('tripay.webhook'), $payload);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        $donation->refresh();
        $this->assertEquals('paid', $donation->payment_status);

        $campaign->refresh();
        $this->assertEquals($initialCollected + 50000, $campaign->collected_amount);
    }

    public function test_pdf_receipt_can_be_downloaded_for_paid_donation(): void
    {
        $donation = Donation::where('payment_status', 'paid')->first();

        // Verifikasi view receipt memuat logo Yakesma
        $view = view('pdf.receipt', [
            'donation' => $donation,
            'institutionName' => 'YAKESMA',
        ])->render();

        $this->assertStringContainsString('Logo YAKESMA', $view);
        $this->assertStringContainsString('data:image/png;base64,', $view);

        $response = $this->get(route('donation.receipt.download', $donation->invoice_number));

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_email_donation_receipt_is_lightweight_and_will_not_be_clipped_by_gmail(): void
    {
        $donation = Donation::where('payment_status', 'paid')->first();

        $html = view('emails.donation_receipt', [
            'donation' => $donation,
            'campaign' => $donation->campaign,
            'institutionName' => 'YAKESMA',
        ])->render();

        // Gmail clips any email >= 102 KB (104,448 bytes). Our email should be well below 50 KB (typically ~6 KB).
        $this->assertLessThan(50 * 1024, strlen($html), 'Email HTML must be under 50 KB to prevent Gmail from clipping');
        $this->assertStringNotContainsString('data:image', $html, 'Email body must not contain base64 image data URIs');
        $this->assertStringContainsString('yakesma-laznas-logo-png_seeklogo-386122.png', $html);
    }
}
