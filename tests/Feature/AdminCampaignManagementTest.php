<?php

namespace Tests\Feature;

use App\Models\Campaign;
use App\Models\CampaignCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCampaignManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        $this->admin = User::where('email', 'admin@donaci.org')->first();
    }

    public function test_guest_cannot_access_campaign_creation_page(): void
    {
        $response = $this->get('/admin/campaigns/create');

        $response->assertRedirect('/admin/login');
    }

    public function test_admin_can_view_campaigns_index_page(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/campaigns');

        $response->assertStatus(200);
        $response->assertSee('Daftar Program Kampanye');
        $response->assertSee('Buat Program Baru');
    }

    public function test_admin_can_view_create_campaign_form(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/campaigns/create');

        $response->assertStatus(200);
        $response->assertSee('Formulir Program Kampanye Baru');
        $response->assertSee('Terbitkan Program');
    }

    public function test_validation_fails_when_required_fields_are_missing(): void
    {
        $response = $this->actingAs($this->admin)->post('/admin/campaigns', []);

        $response->assertSessionHasErrors([
            'title',
            'category_id',
            'target_amount',
            'short_description',
            'story_content',
            'start_date',
        ]);
    }

    public function test_admin_can_create_new_campaign_with_uploaded_banner_image(): void
    {
        Storage::fake('public');

        $category = CampaignCategory::first();
        $image = UploadedFile::fake()->image('banner_bencana.jpg', 800, 600);

        $payload = [
            'category_id' => $category->id,
            'title' => 'Bantuan Logistik Darurat Banjir Bandang',
            'target_amount' => 75000000,
            'short_description' => 'Bantu makanan siap saji dan selimut untuk ribuan warga terdampak.',
            'story_content' => 'Curah hujan ekstrem menyebabkan tanggul jebol dan merendam ratusan rumah warga.',
            'start_date' => now()->format('Y-m-d'),
            'end_date' => now()->addDays(30)->format('Y-m-d'),
            'banner_image' => $image,
            'is_urgent' => '1',
            'is_featured' => '1',
            'status' => 'active',
        ];

        $response = $this->actingAs($this->admin)->post('/admin/campaigns', $payload);

        $response->assertRedirect('/admin/campaigns');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('campaigns', [
            'title' => 'Bantuan Logistik Darurat Banjir Bandang',
            'slug' => 'bantuan-logistik-darurat-banjir-bandang',
            'target_amount' => 75000000,
            'is_urgent' => true,
            'status' => 'active',
        ]);

        $created = Campaign::where('slug', 'bantuan-logistik-darurat-banjir-bandang')->first();
        $this->assertNotNull($created->banner_image);
        $this->assertStringStartsWith('/storage/campaigns/', $created->banner_image);
    }

    public function test_admin_can_view_edit_campaign_form(): void
    {
        $campaign = Campaign::first();

        $response = $this->actingAs($this->admin)->get("/admin/campaigns/{$campaign->id}/edit");

        $response->assertStatus(200);
        $response->assertSee($campaign->title);
    }

    public function test_admin_can_update_existing_campaign(): void
    {
        $campaign = Campaign::first();
        $category = CampaignCategory::first();

        $payload = [
            'category_id' => $category->id,
            'title' => 'Judul Kampanye Telah Diperbarui',
            'target_amount' => 90000000,
            'short_description' => 'Ringkasan baru setelah pembaruan data lapangan.',
            'story_content' => 'Cerita lengkap yang telah diperbarui dengan data kebutuhan logistik terbaru.',
            'start_date' => now()->format('Y-m-d'),
            'end_date' => now()->addDays(60)->format('Y-m-d'),
            'is_urgent' => '0',
            'is_featured' => '1',
            'status' => 'active',
        ];

        $response = $this->actingAs($this->admin)->put("/admin/campaigns/{$campaign->id}", $payload);

        $response->assertRedirect('/admin/campaigns');
        $response->assertSessionHas('success');

        $campaign->refresh();
        $this->assertEquals('Judul Kampanye Telah Diperbarui', $campaign->title);
        $this->assertEquals(90000000, $campaign->target_amount);
    }

    public function test_admin_can_delete_campaign_without_donations_permanently(): void
    {
        $category = CampaignCategory::first();
        $campaign = Campaign::create([
            'category_id' => $category->id,
            'user_id' => $this->admin->id,
            'title' => 'Kampanye Tanpa Donasi',
            'slug' => 'kampanye-tanpa-donasi',
            'short_description' => 'Kampanye baru dibuat tanpa donatur.',
            'story_content' => 'Deskripsi kampanye tanpa donatur.',
            'target_amount' => 10000000,
            'collected_amount' => 0,
            'donor_count' => 0,
            'start_date' => now()->format('Y-m-d'),
            'status' => 'active',
        ]);

        $response = $this->actingAs($this->admin)->delete("/admin/campaigns/{$campaign->id}");

        $response->assertRedirect('/admin/campaigns');
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('campaigns', ['id' => $campaign->id]);
    }

    public function test_admin_deleting_campaign_with_donations_safely_closes_it(): void
    {
        // Temukan kampanye yang sudah memiliki relasi donasi dari seeder
        $campaignWithDonations = Campaign::whereHas('donations')->first();
        $this->assertNotNull($campaignWithDonations);

        $response = $this->actingAs($this->admin)->delete("/admin/campaigns/{$campaignWithDonations->id}");

        $response->assertRedirect('/admin/campaigns');
        $response->assertSessionHas('success');

        // Pastikan tidak dihapus dari basis data, namun statusnya menjadi 'closed'
        $this->assertDatabaseHas('campaigns', [
            'id' => $campaignWithDonations->id,
            'status' => 'closed',
        ]);
    }

    public function test_campaign_with_past_end_date_automatically_closes(): void
    {
        $category = CampaignCategory::first();
        $expiredCampaign = Campaign::create([
            'category_id' => $category->id,
            'user_id' => $this->admin->id,
            'title' => 'Kampanye Kedaluwarsa',
            'slug' => 'kampanye-kedaluwarsa',
            'short_description' => 'Kampanye ini batas waktunya kemarin.',
            'story_content' => 'Deskripsi kampanye yang telah berakhir.',
            'target_amount' => 10000000,
            'collected_amount' => 0,
            'donor_count' => 0,
            'start_date' => now()->subDays(10)->format('Y-m-d'),
            'end_date' => now()->subDay()->format('Y-m-d'),
            'status' => 'active',
        ]);

        $this->assertTrue($expiredCampaign->isExpired());

        // Mengakses index admin memicu Campaign::closeAllExpiredCampaigns()
        $this->actingAs($this->admin)->get('/admin/campaigns');

        $expiredCampaign->refresh();
        $this->assertEquals('closed', $expiredCampaign->status);
    }

    public function test_artisan_close_expired_command_closes_campaign(): void
    {
        $category = CampaignCategory::first();
        $campaign = Campaign::create([
            'category_id' => $category->id,
            'user_id' => $this->admin->id,
            'title' => 'Program Lewat Batas Waktu',
            'slug' => 'program-lewat-batas-waktu',
            'short_description' => 'Batas waktu sudah lewat.',
            'story_content' => 'Deskripsi program yang kedaluwarsa.',
            'target_amount' => 5000000,
            'collected_amount' => 0,
            'donor_count' => 0,
            'start_date' => now()->subDays(15)->format('Y-m-d'),
            'end_date' => now()->subDays(2)->format('Y-m-d'),
            'status' => 'active',
        ]);

        $this->artisan('campaigns:close-expired')
            ->expectsOutputToContain('Berhasil menutup 1 program donasi yang telah melewati batas tanggal.')
            ->assertSuccessful();

        $campaign->refresh();
        $this->assertEquals('closed', $campaign->status);
    }

    public function test_admin_can_create_campaign_with_story_images(): void
    {
        Storage::fake('public');

        $category = CampaignCategory::first();
        $storyImages = [
            UploadedFile::fake()->image('story1.jpg', 600, 400),
            UploadedFile::fake()->image('story2.png', 600, 400),
        ];

        $payload = [
            'category_id' => $category->id,
            'title' => 'Pembangunan Sumur Air Bersih Pelosok',
            'target_amount' => 50000000,
            'short_description' => 'Bantu warga pelosok mendapatkan akses air bersih.',
            'story_content' => 'Ratusan keluarga harus berjalan berkilo-kilo meter setiap hari.',
            'start_date' => now()->format('Y-m-d'),
            'status' => 'active',
            'story_images' => $storyImages,
        ];

        $response = $this->actingAs($this->admin)->post('/admin/campaigns', $payload);

        $response->assertRedirect('/admin/campaigns');
        $response->assertSessionHas('success');

        $campaign = Campaign::where('slug', 'pembangunan-sumur-air-bersih-pelosok')->firstOrFail();
        $this->assertIsArray($campaign->story_images);
        $this->assertCount(2, $campaign->story_images);
        $this->assertStringStartsWith('/storage/campaigns/stories/', $campaign->story_images[0]);
    }

    public function test_admin_can_update_campaign_story_images_and_remove_selected(): void
    {
        Storage::fake('public');

        $campaign = Campaign::first();
        $campaign->update([
            'story_images' => [
                '/storage/campaigns/stories/old_photo_1.jpg',
                '/storage/campaigns/stories/old_photo_2.jpg',
            ],
        ]);

        $newImage = UploadedFile::fake()->image('new_story.jpg', 600, 400);

        $payload = [
            'category_id' => $campaign->category_id,
            'title' => $campaign->title,
            'target_amount' => $campaign->target_amount,
            'short_description' => $campaign->short_description,
            'story_content' => $campaign->story_content,
            'start_date' => $campaign->start_date->format('Y-m-d'),
            'status' => 'active',
            'story_images' => [$newImage],
            'remove_story_images' => ['/storage/campaigns/stories/old_photo_1.jpg'],
        ];

        $response = $this->actingAs($this->admin)->put("/admin/campaigns/{$campaign->id}", $payload);

        $response->assertRedirect('/admin/campaigns');
        $response->assertSessionHas('success');

        $campaign->refresh();
        $this->assertIsArray($campaign->story_images);
        $this->assertCount(2, $campaign->story_images);
        $this->assertNotContains('/storage/campaigns/stories/old_photo_1.jpg', $campaign->story_images);
        $this->assertContains('/storage/campaigns/stories/old_photo_2.jpg', $campaign->story_images);
    }
}
