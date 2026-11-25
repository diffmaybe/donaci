<?php

namespace App\Livewire;

use App\Models\Campaign;
use App\Models\CampaignCategory;
use Illuminate\View\View;
use Livewire\Attributes\Url;
use Livewire\Component;

class CampaignList extends Component
{
    #[Url(as: 'cari', except: '')]
    public string $search = '';

    #[Url(as: 'kategori', except: '')]
    public ?string $selectedCategory = '';

    public int $perPage = 6;

    public function mount(?string $selectedCategory = null): void
    {
        $this->selectedCategory = $selectedCategory ?? '';
    }

    public function updatedSearch(): void
    {
        $this->perPage = 6;
    }

    public function selectCategory(?string $slug = ''): void
    {
        $slug = $slug ?? '';
        if ($this->selectedCategory === $slug) {
            $this->selectedCategory = '';
        } else {
            $this->selectedCategory = $slug;
        }

        $this->perPage = 6;
    }

    public function resetFilters(): void
    {
        $this->search = '';
        $this->selectedCategory = '';
        $this->perPage = 6;
    }

    public function loadMore(): void
    {
        $this->perPage += 6;
    }

    public function render(): View
    {
        // Tutup otomatis semua kampanye yang telah melewati batas tanggal berakhir
        Campaign::closeAllExpiredCampaigns();

        $categories = CampaignCategory::where('is_active', true)
            ->withCount(['campaigns' => fn ($q) => $q->active()])
            ->get();

        $urgentCount = Campaign::active()->where('is_urgent', true)->count();

        $query = Campaign::with('category')->active();

        if ($this->selectedCategory === 'urgent') {
            $query->where('is_urgent', true);
        } elseif (! empty($this->selectedCategory)) {
            $query->whereHas('category', function ($q) {
                $q->where('slug', $this->selectedCategory);
            });
        }

        if (! empty(trim($this->search))) {
            $keyword = trim($this->search);
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                    ->orWhere('short_description', 'like', "%{$keyword}%")
                    ->orWhere('story_content', 'like', "%{$keyword}%")
                    ->orWhereHas('category', function ($cat) use ($keyword) {
                        $cat->where('name', 'like', "%{$keyword}%")
                            ->orWhere('description', 'like', "%{$keyword}%");
                    });
            });
        }

        $totalCount = (clone $query)->count();
        // Program urgent selalu ditampilkan di paling atas, lalu diikuti program lainnya
        $campaigns = $query->orderByDesc('is_urgent')->latest()->take($this->perPage)->get();
        $hasMore = $totalCount > $this->perPage;

        return view('livewire.campaign-list', [
            'campaigns' => $campaigns,
            'categories' => $categories,
            'urgentCount' => $urgentCount,
            'totalCount' => $totalCount,
            'hasMore' => $hasMore,
        ]);
    }
}
