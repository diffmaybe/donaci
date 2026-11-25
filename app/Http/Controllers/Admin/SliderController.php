<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SliderController extends Controller
{
    public function index(): View
    {
        $sliders = Slider::orderBy('order')->latest()->paginate(15);

        return view('admin.sliders.index', compact('sliders'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => 'nullable|string|max:150',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp,svg|max:5120',
            'link_url' => 'nullable|string|max:255',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ], [
            'image.required' => 'Pilih file foto banner terlebih dahulu.',
            'image.image' => 'File harus berupa gambar (JPG, PNG, WEBP, atau SVG).',
            'image.max' => 'Ukuran file banner maksimal 5 MB.',
        ]);

        $imagePath = '';
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $uploadDir = public_path('uploads/sliders');
            if (! file_exists($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $filename = 'slider_'.time().'_'.bin2hex(random_bytes(4)).'.'.$file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);
            $imagePath = 'uploads/sliders/'.$filename;
        }

        Slider::create([
            'title' => $request->input('title'),
            'image' => $imagePath,
            'link_url' => $request->input('link_url'),
            'order' => (int) $request->input('order', 0),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.sliders.index')
            ->with('success', 'Banner foto slider berhasil ditambahkan!');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $slider = Slider::findOrFail($id);

        $request->validate([
            'title' => 'nullable|string|max:150',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:5120',
            'link_url' => 'nullable|string|max:255',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $data = [
            'title' => $request->input('title'),
            'link_url' => $request->input('link_url'),
            'order' => (int) $request->input('order', 0),
            'is_active' => $request->boolean('is_active', true),
        ];

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $uploadDir = public_path('uploads/sliders');
            if (! file_exists($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            // Hapus file lama jika ada
            if ($slider->image && file_exists(public_path($slider->image))) {
                @unlink(public_path($slider->image));
            }

            $filename = 'slider_'.time().'_'.bin2hex(random_bytes(4)).'.'.$file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);
            $data['image'] = 'uploads/sliders/'.$filename;
        }

        $slider->update($data);

        return redirect()->route('admin.sliders.index')
            ->with('success', 'Banner foto slider berhasil diperbarui!');
    }

    public function destroy(int $id): RedirectResponse
    {
        $slider = Slider::findOrFail($id);

        if ($slider->image && file_exists(public_path($slider->image))) {
            @unlink(public_path($slider->image));
        }

        $slider->delete();

        return redirect()->route('admin.sliders.index')
            ->with('success', 'Banner foto slider berhasil dihapus!');
    }
}
