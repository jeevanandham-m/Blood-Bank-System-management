<?php

namespace App\Http\Controllers;

use App\Models\Donor;
use Illuminate\Support\Facades\Auth;

class DonationHistoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $donor = Donor::where('user_id', Auth::id())->first();

        if (!$donor) {
            return redirect()->route('donor.history.not-donor');
        }
        
        $histories = $donor->donationHistories()
            ->latest('donation_date')
            ->paginate(5);
        return view('donor.history', compact('histories', 'donor'));
    }

    /**
     * Display a page for the non Donor.
     */
    public function notdonor()
    {
        return view('donor.not-donor');
    }
}
