<?php

namespace Tests\Feature;

use App\Models\Campaign;
use App\Models\CampaignCategory;
use App\Models\Donation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserRegistrationAndApprovalTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_page_can_be_rendered(): void
    {
        $response = $this->get(route('register'));

        $response->assertStatus(200);
        $response->assertSee('Daftar Akun Donatur');
        $response->assertSee('Nama Lengkap');
        $response->assertSee('Alamat Email');
        $response->assertSee('No. HP / WhatsApp');
        $response->assertSee('Kata Sandi');
        $response->assertSee('DAFTAR SEKARANG');
    }

    public function test_login_page_has_register_link(): void
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
        $response->assertSee('Belum punya akun?');
        $response->assertSee('Register disini');
        $response->assertSee(route('register'));
    }

    public function test_donor_can_register_and_automatically_logs_in(): void
    {
        $response = $this->post(route('register.submit'), [
            'name' => 'Donatur Dermawan',
            'email' => 'donatur@example.com',
            'phone' => '081234567890',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect(route('donor.dashboard'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'name' => 'Donatur Dermawan',
            'email' => 'donatur@example.com',
            'phone' => '081234567890',
            'role' => 'donatur',
            'status' => 'active',
            'is_active' => true,
        ]);

        $this->assertAuthenticated();
        $this->assertEquals('donatur', auth()->user()->role);
    }

    public function test_donor_login_redirects_to_donor_dashboard(): void
    {
        User::create([
            'name' => 'Donatur Tetap',
            'email' => 'tetap@example.com',
            'phone' => '081233334444',
            'password' => Hash::make('secret123'),
            'role' => 'donatur',
            'status' => 'active',
            'is_active' => true,
        ]);

        $response = $this->post(route('login.submit'), [
            'email' => 'tetap@example.com',
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('donor.dashboard'));
        $this->assertAuthenticated();
    }

    public function test_admin_login_redirects_to_admin_dashboard(): void
    {
        User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@donaci.org',
            'password' => Hash::make('password123'),
            'role' => 'superadmin',
            'status' => 'active',
            'is_active' => true,
        ]);

        $response = $this->post(route('login.submit'), [
            'email' => 'admin@donaci.org',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
    }

    public function test_donor_cannot_access_admin_panel(): void
    {
        $donor = User::create([
            'name' => 'Donatur Biasa',
            'email' => 'biasa@example.com',
            'password' => Hash::make('secret123'),
            'role' => 'donatur',
            'status' => 'active',
            'is_active' => true,
        ]);

        $this->actingAs($donor);

        $response = $this->get(route('admin.dashboard'));
        $response->assertRedirect(route('donor.dashboard'));
    }

    public function test_donor_dashboard_displays_historical_donations(): void
    {
        $category = CampaignCategory::create([
            'name' => 'Pendidikan',
            'slug' => 'pendidikan',
        ]);

        $admin = User::create([
            'name' => 'Admin Pembuat Campaign',
            'email' => 'admin-creator@donaci.org',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
            'status' => 'active',
            'is_active' => true,
        ]);

        $campaign = Campaign::create([
            'user_id' => $admin->id,
            'category_id' => $category->id,
            'title' => 'Beasiswa Yatim',
            'slug' => 'beasiswa-yatim',
            'short_description' => 'Bantu pendidikan anak yatim dhuafa.',
            'story_content' => 'Deskripsi lengkap kisah program beasiswa yatim.',
            'start_date' => now()->toDateString(),
            'target_amount' => 10000000,
            'collected_amount' => 500000,
            'status' => 'active',
        ]);

        Donation::create([
            'invoice_number' => 'DON-TEST-123',
            'campaign_id' => $campaign->id,
            'donor_name' => 'Donatur Dermawan',
            'donor_email' => 'dermawan@example.com',
            'donor_phone' => '081299998888',
            'donation_amount' => 100000,
            'fee_amount' => 0,
            'total_amount' => 100000,
            'payment_method' => 'MANUAL_BSI',
            'payment_channel' => 'MANUAL_BSI',
            'payment_status' => 'paid',
        ]);

        $donor = User::create([
            'name' => 'Donatur Dermawan',
            'email' => 'dermawan@example.com',
            'phone' => '081299998888',
            'password' => Hash::make('secret123'),
            'role' => 'donatur',
            'status' => 'active',
            'is_active' => true,
        ]);

        $this->actingAs($donor);

        $response = $this->get(route('donor.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Donatur Dermawan');
        $response->assertSee('Beasiswa Yatim');
        $response->assertSee('DON-TEST-123');
        $response->assertSee('Rp 100.000');
        $response->assertSee('Berhasil');
    }
}
