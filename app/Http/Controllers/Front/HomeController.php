<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\CampaignCategory;
use App\Models\Donation;
use App\Models\Setting;
use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        // Tutup otomatis semua kampanye yang telah melewati batas tanggal berakhir
        Campaign::closeAllExpiredCampaigns();

        $selectedCategory = $request->query('kategori');

        $categories = CampaignCategory::where('is_active', true)
            ->withCount(['campaigns' => fn ($q) => $q->active()])
            ->get();

        $campaignsQuery = Campaign::with('category')->active();

        if ($selectedCategory) {
            $campaignsQuery->whereHas('category', function ($q) use ($selectedCategory) {
                $q->where('slug', $selectedCategory);
            });
        }

        $campaigns = $campaignsQuery->latest()->paginate(9);

        // Agregasi statistik dampak lembaga
        $totalCollected = (float) Donation::where('payment_status', 'paid')->sum('donation_amount');
        $totalDonors = (int) Donation::where('payment_status', 'paid')->count();
        $totalPrograms = (int) Campaign::count();

        $institutionName = Setting::get('institution_name', 'Yakesma Riau');
        $institutionTagline = Setting::get('institution_tagline', 'Platform Donasi Amanah, Transparan, & Sahabat Semua Usia');

        $sliders = Slider::where('is_active', true)->orderBy('order')->latest()->get();

        return view('front.home', compact(
            'campaigns',
            'categories',
            'selectedCategory',
            'totalCollected',
            'totalDonors',
            'totalPrograms',
            'institutionName',
            'institutionTagline',
            'sliders'
        ));
    }
}
