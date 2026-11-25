<?php

namespace Tests\Feature;

use App\Models\Campaign;
use App\Models\CampaignCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        $this->admin = User::where('email', 'admin@donaci.org')->first();
    }

    public function test_guest_cannot_access_categories(): void
    {
        $response = $this->get('/admin/categories');
        $response->assertRedirect('/admin/login');
    }

    public function test_admin_can_view_categories_list(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/categories');

        $response->assertStatus(200);
        $response->assertSee('Kategori Program Donasi');
        $response->assertSee('Tambah Kategori Baru');
    }

    public function test_admin_can_create_new_category(): void
    {
        $response = $this->actingAs($this->admin)->post('/admin/categories', [
            'name' => 'Santunan Santri Penghafal Quran',
            'icon' => 'academic-cap',
            'description' => 'Program infaq dan sedekah untuk santri tahfidz dhuafa.',
            'is_active' => '1',
        ]);

        $response->assertRedirect('/admin/categories');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('campaign_categories', [
            'name' => 'Santunan Santri Penghafal Quran',
            'slug' => 'santunan-santri-penghafal-quran',
            'icon' => 'academic-cap',
            'is_active' => true,
        ]);
    }

    public function test_category_slug_auto_handles_duplicates(): void
    {
        CampaignCategory::create([
            'name' => 'Bantuan Yatim',
            'slug' => 'bantuan-yatim',
            'icon' => 'heart',
            'is_active' => true,
        ]);

        $this->actingAs($this->admin)->post('/admin/categories', [
            'name' => 'Bantuan Yatim',
            'icon' => 'heart',
            'is_active' => '1',
        ]);

        $this->assertDatabaseHas('campaign_categories', [
            'name' => 'Bantuan Yatim',
            'slug' => 'bantuan-yatim-1',
        ]);
    }

    public function test_admin_can_update_category(): void
    {
        $category = CampaignCategory::create([
            'name' => 'Kategori Lama',
            'slug' => 'kategori-lama',
            'icon' => 'tag',
            'description' => 'Deskripsi lama',
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->admin)->put("/admin/categories/{$category->id}", [
            'name' => 'Kategori Baru Diperbarui',
            'icon' => 'shield-check',
            'description' => 'Deskripsi baru yang diperbarui',
            'is_active' => '0',
        ]);

        $response->assertRedirect('/admin/categories');
        $response->assertSessionHas('success');

        $category->refresh();
        $this->assertEquals('Kategori Baru Diperbarui', $category->name);
        $this->assertEquals('kategori-baru-diperbarui', $category->slug);
        $this->assertEquals('shield-check', $category->icon);
        $this->assertFalse($category->is_active);
    }

    public function test_admin_can_delete_unused_category(): void
    {
        $category = CampaignCategory::create([
            'name' => 'Kategori Tanpa Program',
            'slug' => 'kategori-tanpa-program',
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->admin)->delete("/admin/categories/{$category->id}");

        $response->assertRedirect('/admin/categories');
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('campaign_categories', [
            'id' => $category->id,
        ]);
    }

    public function test_admin_cannot_delete_category_that_has_campaigns(): void
    {
        $category = CampaignCategory::create([
            'name' => 'Kategori Terpakai',
            'slug' => 'kategori-terpakai',
            'is_active' => true,
        ]);

        Campaign::create([
            'category_id' => $category->id,
            'user_id' => $this->admin->id,
            'title' => 'Program Uji Coba Kategori',
            'slug' => 'program-uji-coba-kategori',
            'banner_image' => 'campaigns/test.jpg',
            'short_description' => 'Deskripsi singkat',
            'story_content' => 'Konten cerita lengkap program donasi',
            'target_amount' => 10000000,
            'collected_amount' => 0,
            'donor_count' => 0,
            'start_date' => now(),
            'end_date' => now()->addDays(30),
            'status' => 'active',
        ]);

        $response = $this->actingAs($this->admin)->delete("/admin/categories/{$category->id}");

        $response->assertRedirect('/admin/categories');
        $response->assertSessionHas('error');

        $this->assertDatabaseHas('campaign_categories', [
            'id' => $category->id,
        ]);
    }
}
