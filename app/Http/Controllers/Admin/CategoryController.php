<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CampaignCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = CampaignCategory::withCount('campaigns')
            ->orderBy('id', 'desc')
            ->paginate(15);

        $totalCategories = CampaignCategory::count();
        $activeCategories = CampaignCategory::where('is_active', true)->count();

        return view('admin.categories.index', compact('categories', 'totalCategories', 'activeCategories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'icon' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:500',
            'is_active' => 'nullable|boolean',
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.max' => 'Nama kategori maksimal 100 karakter.',
        ]);

        $baseSlug = Str::slug($request->name);
        if (empty($baseSlug)) {
            $baseSlug = 'kategori-'.time();
        }

        $slug = $baseSlug;
        $counter = 1;
        while (CampaignCategory::where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
        }

        CampaignCategory::create([
            'name' => trim($request->name),
            'slug' => $slug,
            'icon' => $request->input('icon', 'tag'),
            'description' => $request->input('description'),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori baru berhasil ditambahkan!');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $category = CampaignCategory::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:100',
            'icon' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:500',
            'is_active' => 'nullable|boolean',
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.max' => 'Nama kategori maksimal 100 karakter.',
        ]);

        $name = trim($request->name);
        $slug = $category->slug;

        if ($name !== $category->name) {
            $baseSlug = Str::slug($name);
            if (empty($baseSlug)) {
                $baseSlug = 'kategori-'.$category->id;
            }
            $slug = $baseSlug;
            $counter = 1;
            while (CampaignCategory::where('slug', $slug)->where('id', '!=', $category->id)->exists()) {
                $slug = $baseSlug.'-'.$counter;
                $counter++;
            }
        }

        $category->update([
            'name' => $name,
            'slug' => $slug,
            'icon' => $request->input('icon', $category->icon ?: 'tag'),
            'description' => $request->input('description'),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori program berhasil diperbarui!');
    }

    public function destroy(int $id): RedirectResponse
    {
        $category = CampaignCategory::findOrFail($id);

        $campaignCount = $category->campaigns()->count();
        if ($campaignCount > 0) {
            return redirect()->route('admin.categories.index')
                ->with('error', "Kategori '{$category->name}' tidak dapat dihapus karena masih digunakan oleh {$campaignCount} program kampanye. Anda dapat menonaktifkan statusnya.");
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', "Kategori '{$category->name}' berhasil dihapus.");
    }
}
