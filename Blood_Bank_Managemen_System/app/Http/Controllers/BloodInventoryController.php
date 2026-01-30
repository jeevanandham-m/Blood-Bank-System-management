<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBloodInventoryRequest;
use App\Http\Requests\ViewInventoryRequest;
use App\Models\BloodInventory;
use App\Models\DonationHistory;
use App\Models\Donor;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class BloodInventoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(ViewInventoryRequest $request)
    {
        $query = BloodInventory::select(
            'blood_type',
            DB::raw('SUM(quantity) as quantity'),
            'donated_at',
            'expires_at',
            'status',
        );
        if ($request->filled('blood_type')) {
            $query->where('blood_type', $request->blood_type);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        $inventories = $query->groupBy(
            'blood_type',
            'donated_at',
            'expires_at',
            'status',
        )
            ->orderBy('blood_type')
            ->orderBy('donated_at')
            ->paginate(5);

        return view('inventory.view_inventory', compact('inventories'));
    }

    public function create()
    {
        return view('inventory.add_inventory');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBloodInventoryRequest $request)
    {
        try {
            $validated = $request->validated();

            DB::transaction(function () use ($validated) {
                $now = Carbon::now();

                BloodInventory::create([
                    'blood_type' => $validated['blood_type'],
                    'quantity' => $validated['quantity'],
                    'donated_at' => $now,
                    'expires_at' => $now->copy()->addDays(35),
                ]);

                DonationHistory::create([
                    'donor_id' => $validated['donor_id'],
                    'blood_type' => $validated['blood_type'],
                    'donation_date' => $now,
                ]);

                $donor = Donor::findOrFail($validated['donor_id']);
                $donor->update([
                    'last_donation_date' => $now,
                ]);
            });
            return back()
                ->with('success', 'Blood Donation Recorded Successfully!');
        } catch (\Throwable $e) {
            report($e);
            return back()->with('error', 'Failed to record donation. Please try again.');
        }
    }
}
