<?php

namespace Tests\Feature;

use App\Models\Donation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDonationManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        $this->admin = User::where('email', 'admin@donaci.org')->first();
    }

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $response = $this->get('/admin/donations');

        $response->assertRedirect('/admin/login');
    }

    public function test_admin_can_login_successfully(): void
    {
        $response = $this->post('/admin/login', [
            'email' => 'admin@donaci.org',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/admin');
        $this->assertAuthenticatedAs($this->admin);
    }

    public function test_admin_dashboard_loads_metrics_and_transactions(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin');

        $response->assertStatus(200);
        $response->assertSee('Ringkasan & Metrik Pengumpulan Donasi');
        $response->assertSee('Total Donasi Lunas');
    }

    public function test_admin_can_view_and_filter_donations_list(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/donations?status=paid');

        $response->assertStatus(200);
        $response->assertSee('Daftar Transaksi Donasi');
    }

    public function test_admin_can_view_donation_detail(): void
    {
        $donation = Donation::first();

        $response = $this->actingAs($this->admin)->get("/admin/donations/{$donation->id}");

        $response->assertStatus(200);
        $response->assertSee($donation->invoice_number);
        $response->assertSee($donation->donor_name);
    }

    public function test_admin_can_manually_mark_pending_donation_as_paid(): void
    {
        $donation = Donation::create([
            'invoice_number' => 'DNC-PENDING-001',
            'campaign_id' => 1,
            'donor_name' => 'Bpk. Hendra',
            'donor_email' => 'hendra@example.com',
            'donation_amount' => 150000,
            'fee_amount' => 4500,
            'total_amount' => 154500,
            'payment_channel' => 'BCAVA',
            'payment_status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin)
            ->post("/admin/donations/{$donation->id}/mark-paid");

        $response->assertSessionHas('success');

        $donation->refresh();
        $this->assertEquals('paid', $donation->payment_status);
        $this->assertNotNull($donation->paid_at);
    }

    public function test_admin_can_resend_receipt_email_for_paid_donation(): void
    {
        $donation = Donation::where('payment_status', 'paid')->first();

        $response = $this->actingAs($this->admin)
            ->post("/admin/donations/{$donation->id}/resend-receipt");

        $response->assertSessionHas('success');
    }

    public function test_admin_can_export_donations_to_csv(): void
    {
        $response = $this->actingAs($this->admin)
            ->get('/admin/donations/export');

        $response->assertStatus(200);
        $this->assertStringContainsString('text/csv', $response->headers->get('content-type'));
    }

    public function test_admin_can_update_donation_data_via_popup_modal(): void
    {
        $donation = Donation::create([
            'invoice_number' => 'DNC-EDIT-001',
            'campaign_id' => 1,
            'donor_name' => 'Donatur Lama',
            'donor_email' => 'lama@example.com',
            'donor_phone' => '081234567890',
            'donation_amount' => 50000,
            'fee_amount' => 0,
            'total_amount' => 50000,
            'payment_channel' => 'MANUAL_BSI',
            'payment_status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin)->put(route('admin.donations.update', $donation->id), [
            'donor_name' => 'Donatur Baru Terverifikasi',
            'donor_email' => 'baru@example.com',
            'donor_phone' => '089876543210',
            'total_amount' => 100000,
            'payment_status' => 'paid',
            'prayer_note' => 'Semoga berkah selalu',
            'is_anonymous' => 1,
        ]);

        $response->assertSessionHas('success');

        $donation->refresh();
        $this->assertEquals('Donatur Baru Terverifikasi', $donation->donor_name);
        $this->assertEquals('baru@example.com', $donation->donor_email);
        $this->assertEquals('089876543210', $donation->donor_phone);
        $this->assertEquals(100000, (int) $donation->total_amount);
        $this->assertEquals('paid', $donation->payment_status);
        $this->assertTrue($donation->is_anonymous);
        $this->assertEquals('Semoga berkah selalu', $donation->prayer_note);
    }
}
