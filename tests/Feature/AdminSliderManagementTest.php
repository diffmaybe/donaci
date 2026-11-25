<?php

namespace Tests\Feature;

use App\Models\Slider;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AdminSliderManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        $this->admin = User::where('email', 'admin@donaci.org')->first();
    }

    public function test_admin_can_view_sliders_page(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.sliders.index'));

        $response->assertStatus(200);
        $response->assertSee('Banner Foto Slider Beranda');
    }

    public function test_admin_can_upload_new_slider_image(): void
    {
        $file = UploadedFile::fake()->image('banner_hero.jpg', 1200, 600);

        $response = $this->actingAs($this->admin)->post(route('admin.sliders.store'), [
            'title' => 'Program Ramadhan Berbagi',
            'image' => $file,
            'link_url' => '/program/ramadhan',
            'order' => 1,
            'is_active' => 1,
        ]);

        $response->assertRedirect(route('admin.sliders.index'));
        $response->assertSessionHas('success');

        $slider = Slider::where('title', 'Program Ramadhan Berbagi')->first();
        $this->assertNotNull($slider);
        $this->assertFileExists(public_path($slider->image));

        // Clean up
        if (file_exists(public_path($slider->image))) {
            unlink(public_path($slider->image));
        }
    }

    public function test_admin_can_update_existing_slider(): void
    {
        $slider = Slider::create([
            'title' => 'Judul Lama',
            'image' => 'uploads/sliders/dummy.jpg',
            'link_url' => '/program/lama',
            'order' => 1,
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->admin)->put(route('admin.sliders.update', $slider->id), [
            'title' => 'Judul Baru Diperbarui',
            'link_url' => '/program/baru',
            'order' => 5,
            'is_active' => 1,
        ]);

        $response->assertRedirect(route('admin.sliders.index'));
        $slider->refresh();
        $this->assertEquals('Judul Baru Diperbarui', $slider->title);
        $this->assertEquals('/program/baru', $slider->link_url);
        $this->assertEquals(5, $slider->order);
    }

    public function test_admin_can_delete_slider(): void
    {
        $slider = Slider::create([
            'title' => 'Slider Mau Dihapus',
            'image' => 'uploads/sliders/delete_me.jpg',
            'link_url' => '#',
            'order' => 99,
            'is_active' => false,
        ]);

        $response = $this->actingAs($this->admin)->delete(route('admin.sliders.destroy', $slider->id));

        $response->assertRedirect(route('admin.sliders.index'));
        $this->assertDatabaseMissing('sliders', ['id' => $slider->id]);
    }

    public function test_home_page_displays_active_sliders(): void
    {
        Slider::create([
            'title' => 'Banner Kebaikan Nusantara',
            'image' => 'uploads/sliders/default_banner_1.svg',
            'link_url' => '#',
            'order' => 1,
            'is_active' => true,
        ]);

        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('default_banner_1.svg');
    }
}
