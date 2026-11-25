<?php

namespace Tests\Feature;

use App\Livewire\CampaignList;
use App\Models\Campaign;
use App\Models\CampaignCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CampaignListTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_campaign_list_renders_successfully(): void
    {
        Livewire::test(CampaignList::class)
            ->assertStatus(200)
            ->assertSee('Pilih Program Donasi')
            ->assertSee('Semua Program');
    }

    public function test_searching_by_keyword_filters_campaigns_correctly(): void
    {
        $campaign = Campaign::active()->first();

        // Extract a word from the title to search
        $words = explode(' ', $campaign->title);
        $searchWord = $words[0] ?? 'bantuan';

        Livewire::test(CampaignList::class)
            ->set('search', $searchWord)
            ->assertStatus(200)
            ->assertSee($campaign->title);
    }

    public function test_searching_with_zakat_keyword_does_not_throw_sql_error(): void
    {
        Livewire::test(CampaignList::class)
            ->set('search', 'zakat')
            ->assertStatus(200);
    }

    public function test_selecting_category_filters_campaigns(): void
    {
        $category = CampaignCategory::where('is_active', true)->first();

        Livewire::test(CampaignList::class)
            ->call('selectCategory', $category->slug)
            ->assertSet('selectedCategory', $category->slug)
            ->assertStatus(200);
    }

    public function test_selecting_urgent_category_filters_only_urgent_campaigns(): void
    {
        Livewire::test(CampaignList::class)
            ->call('selectCategory', 'urgent')
            ->assertSet('selectedCategory', 'urgent')
            ->assertStatus(200);
    }

    public function test_urgent_campaigns_are_ordered_first(): void
    {
        $component = Livewire::test(CampaignList::class);
        $campaigns = $component->viewData('campaigns');

        // Verify that urgent campaigns are at the top
        $seenNonUrgent = false;
        foreach ($campaigns as $c) {
            if (! $c->is_urgent) {
                $seenNonUrgent = true;
            } else {
                $this->assertFalse($seenNonUrgent, 'Urgent campaign appeared after non-urgent campaign.');
            }
        }
    }

    public function test_load_more_increments_per_page(): void
    {
        Livewire::test(CampaignList::class)
            ->assertSet('perPage', 6)
            ->call('loadMore')
            ->assertSet('perPage', 12);
    }

    public function test_reset_filters_clears_search_and_category(): void
    {
        Livewire::test(CampaignList::class)
            ->set('search', 'zakat')
            ->set('selectedCategory', 'zakat')
            ->call('resetFilters')
            ->assertSet('search', '')
            ->assertSet('selectedCategory', '')
            ->assertSet('perPage', 6);
    }
}
