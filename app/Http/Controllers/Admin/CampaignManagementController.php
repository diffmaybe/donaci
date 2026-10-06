<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCampaignRequest;
use App\Http\Requests\Admin\UpdateCampaignRequest;
use App\Models\Campaign;
use App\Models\CampaignCategory;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CampaignManagementController extends Controller
{
    public function index(Request $request): View
    {
        // Tutup otomatis program yang telah melewati batas waktu
        Campaign::closeAllExpiredCampaigns();

        $query = Campaign::with(['category', 'author'])->withCount('donations')->latest();

        if ($search = $request->input('search')) {
            $query->where('title', 'like', "%{$search}%");
        }

        if ($categoryId = $request->input('category_id')) {
            $query->where('category_id', $categoryId);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $campaigns = $query->paginate(10)->withQueryString();
        $categories = CampaignCategory::where('is_active', true)->get();

        $totalCampaigns = Campaign::count();
        $activeCampaigns = Campaign::where('status', 'active')->count();
        $totalCollected = (float) Campaign::sum('collected_amount');

        return view('admin.campaigns.index', compact(
            'campaigns',
            'categories',
            'totalCampaigns',
            'activeCampaigns',
            'totalCollected'
        ));
    }

    public function create(): View
    {
        $categories = CampaignCategory::where('is_active', true)->get();

        return view('admin.campaigns.create', compact('categories'));
    }

    public function store(StoreCampaignRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        // Buat slug unik
        $baseSlug = Str::slug($validated['title']);
        $slug = $baseSlug;
        $counter = 1;
        while (Campaign::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        // Tangani Banner Gambar
        $bannerPath = null;
        if ($request->hasFile('banner_image')) {
            $file = $request->file('banner_image');
            $filename = time().'_'.Str::random(8).'.'.$file->getClientOriginalExtension();
            $path = $file->storeAs('campaigns', $filename, 'public');
            $bannerPath = '/storage/'.$path;
        } elseif (! empty($validated['banner_image_url'])) {
            $bannerPath = $validated['banner_image_url'];
        }

        // Tangani Foto Dokumentasi Cerita / Latar Belakang
        $storyImages = [];
        if ($request->hasFile('story_images')) {
            foreach ($request->file('story_images') as $file) {
                if ($file->isValid()) {
                    $filename = time().'_'.Str::random(10).'.'.$file->getClientOriginalExtension();
                    $path = $file->storeAs('campaigns/stories', $filename, 'public');
                    $storyImages[] = '/storage/'.$path;
                }
            }
        }

        $campaign = Campaign::create([
            'category_id' => $validated['category_id'],
            'user_id' => auth()->id() ?? 1,
            'title' => $validated['title'],
            'slug' => $slug,
            'banner_image' => $bannerPath,
            'short_description' => $validated['short_description'],
            'story_content' => $validated['story_content'],
            'story_images' => ! empty($storyImages) ? $storyImages : null,
            'target_amount' => $validated['target_amount'],
            'collected_amount' => 0,
            'donor_count' => 0,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'] ?? null,
            'is_urgent' => $request->boolean('is_urgent'),
            'is_featured' => $request->boolean('is_featured'),
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.campaigns.index')
            ->with('success', "Program kampanye '{$campaign->title}' berhasil dibuat dan siap menerima donasi.");
    }

    public function edit(int $id): View
    {
        $campaign = Campaign::findOrFail($id);
        $categories = CampaignCategory::where('is_active', true)->get();

        return view('admin.campaigns.edit', compact('campaign', 'categories'));
    }

    public function update(UpdateCampaignRequest $request, int $id): RedirectResponse
    {
        $campaign = Campaign::findOrFail($id);
        $validated = $request->validated();

        // Tangani Gambar Baru
        if ($request->hasFile('banner_image')) {
            // Hapus gambar lama jika file lokal
            if ($campaign->banner_image && str_starts_with($campaign->banner_image, '/storage/campaigns/')) {
                $oldPath = str_replace('/storage/', '', $campaign->banner_image);
                Storage::disk('public')->delete($oldPath);
            }

            $file = $request->file('banner_image');
            $filename = time().'_'.Str::random(8).'.'.$file->getClientOriginalExtension();
            $path = $file->storeAs('campaigns', $filename, 'public');
            $campaign->banner_image = '/storage/'.$path;
        } elseif (! empty($validated['banner_image_url'])) {
            $campaign->banner_image = $validated['banner_image_url'];
        }

        // Tangani Foto Dokumentasi Cerita / Latar Belakang
        $currentStoryImages = is_array($campaign->story_images) ? $campaign->story_images : [];

        // Hapus foto lama jika ditandai untuk dihapus
        if ($request->has('remove_story_images')) {
            $removeImages = (array) $request->input('remove_story_images');
            foreach ($removeImages as $imgPath) {
                if (in_array($imgPath, $currentStoryImages, true)) {
                    if (str_starts_with($imgPath, '/storage/campaigns/stories/')) {
                        $oldPath = str_replace('/storage/', '', $imgPath);
                        Storage::disk('public')->delete($oldPath);
                    }
                }
            }
            $currentStoryImages = array_values(array_diff($currentStoryImages, $removeImages));
        }

        // Tambah foto baru jika ada yang diunggah
        if ($request->hasFile('story_images')) {
            foreach ($request->file('story_images') as $file) {
                if ($file->isValid()) {
                    $filename = time().'_'.Str::random(10).'.'.$file->getClientOriginalExtension();
                    $path = $file->storeAs('campaigns/stories', $filename, 'public');
                    $currentStoryImages[] = '/storage/'.$path;
                }
            }
        }

        $status = $validated['status'];
        if ($status === 'active' && ! empty($validated['end_date']) && Carbon::parse($validated['end_date'])->endOfDay()->isPast()) {
            $status = 'closed';
        }

        $campaign->update([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'short_description' => $validated['short_description'],
            'story_content' => $validated['story_content'],
            'story_images' => ! empty($currentStoryImages) ? $currentStoryImages : null,
            'target_amount' => $validated['target_amount'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'] ?? null,
            'is_urgent' => $request->boolean('is_urgent'),
            'is_featured' => $request->boolean('is_featured'),
            'status' => $status,
            'banner_image' => $campaign->banner_image,
        ]);

        return redirect()->route('admin.campaigns.index')
            ->with('success', "Perubahan program kampanye '{$campaign->title}' berhasil disimpan.");
    }

    public function destroy(int $id): RedirectResponse
    {
        $campaign = Campaign::withCount('donations')->findOrFail($id);

        if ($campaign->donations_count > 0) {
            // Jika sudah ada histori donasi, jangan hapus data transaksi tapi tutup program
            $campaign->update(['status' => 'closed']);

            return redirect()->route('admin.campaigns.index')
                ->with('success', "Program '{$campaign->title}' memiliki histori donasi dan berhasil ditutup (closed), data finansial tetap aman.");
        }

        if ($campaign->banner_image && str_starts_with($campaign->banner_image, '/storage/campaigns/')) {
            $oldPath = str_replace('/storage/', '', $campaign->banner_image);
            Storage::disk('public')->delete($oldPath);
        }

        $campaign->delete();

        return redirect()->route('admin.campaigns.index')
            ->with('success', 'Program kampanye berhasil dihapus.');
    }
}
