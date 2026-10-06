<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Donation;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = Carbon::today();
        $startOfMonth = Carbon::now()->startOfMonth();

        // Statistik Donasi
        $totalCollected = (float) Donation::where('payment_status', 'paid')->sum('donation_amount');
        $thisMonthCollected = (float) Donation::where('payment_status', 'paid')
            ->where('paid_at', '>=', $startOfMonth)
            ->sum('donation_amount');
        $todayCollected = (float) Donation::where('payment_status', 'paid')
            ->where('paid_at', '>=', $today)
            ->sum('donation_amount');

        $totalPaidCount = Donation::where('payment_status', 'paid')->count();
        $totalPendingCount = Donation::where('payment_status', 'pending')->count();
        $totalCampaigns = Campaign::count();

        // 8 Transaksi Terbaru
        $recentDonations = Donation::with('campaign')
            ->latest()
            ->take(8)
            ->get();

        // Program Teratas
        $topCampaigns = Campaign::with('category')
            ->orderByDesc('collected_amount')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalCollected',
            'thisMonthCollected',
            'todayCollected',
            'totalPaidCount',
            'totalPendingCount',
            'totalCampaigns',
            'recentDonations',
            'topCampaigns'
        ));
    }
}
