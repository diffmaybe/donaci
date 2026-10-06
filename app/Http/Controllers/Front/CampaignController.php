<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use Illuminate\View\View;

class CampaignController extends Controller
{
    public function show(string $slug): View
    {
        $campaign = Campaign::with([
            'category',
            'updates.author',
            'paidDonations' => function ($query) {
                $query->take(15);
            },
        ])->where('slug', $slug)->firstOrFail();

        // Otomatis tutup status kampanye jika telah melewati batas waktu
        $campaign->checkAndCloseIfExpired();

        return view('front.campaign_show', compact('campaign'));
    }

    public function donate(string $slug): View
    {
        $campaign = Campaign::with(['category'])->where('slug', $slug)->firstOrFail();

        // Otomatis tutup status kampanye jika telah melewati batas waktu
        $campaign->checkAndCloseIfExpired();

        return view('front.campaign_donate', compact('campaign'));
    }
}
