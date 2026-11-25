<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DonorProfileController extends Controller
{
    /**
     * Tampilkan riwayat dan statistik donasi donatur yang sedang login.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();

        // Cari riwayat donasi berdasarkan email atau nomor HP donatur
        $donationsQuery = Donation::with('campaign.category')
            ->where(function ($query) use ($user) {
                $query->where('donor_email', $user->email);

                if (! empty($user->phone)) {
                    $cleanedPhone = preg_replace('/[^0-9]/', '', $user->phone);
                    $query->orWhere('donor_phone', $user->phone)
                        ->orWhere('donor_phone', $cleanedPhone);
                }
            })
            ->latest();

        $donations = $donationsQuery->paginate(10);

        // Hitung akumulasi statistik donasi yang berhasil (paid)
        $paidDonations = Donation::where(function ($query) use ($user) {
            $query->where('donor_email', $user->email);

            if (! empty($user->phone)) {
                $cleanedPhone = preg_replace('/[^0-9]/', '', $user->phone);
                $query->orWhere('donor_phone', $user->phone)
                    ->orWhere('donor_phone', $cleanedPhone);
            }
        })->where('payment_status', 'paid')->get();

        $totalDonated = (float) $paidDonations->sum('total_amount');
        $totalPrograms = $paidDonations->pluck('campaign_id')->unique()->count();
        $totalCount = $paidDonations->count();

        return view('front.donor.dashboard', compact(
            'user',
            'donations',
            'totalDonated',
            'totalPrograms',
            'totalCount'
        ));
    }
}
