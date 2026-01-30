<?php

namespace App\Http\Controllers;

use App\Models\Donor;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreDonorRequest;
use App\Mail\DonorApprovedMail;
use App\Mail\DonorRejectedMail;
use Illuminate\Support\Facades\DB;

class DonorController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $donor = Donor::where('user_id', Auth::id())->first();
        return view('donor.create', compact('donor'));
    }

    /**
     * Store a newly created resource in storage if fails DB rollback.
     */
    public function store(StoreDonorRequest $request)
    {
        try {
            $validated = $request->validated();
            DB::transaction(function () use ($validated) {
                Donor::updateOrCreate(
                    ['user_id' => Auth::id()],
                    array_merge(
                        $validated,
                        [
                            'user_id' => Auth::id(),
                            'approval_status' => 'pending',
                            'last_donation_date' => null,
                        ]
                    )
                );
            });

            return redirect()
                ->route('donor.thank')
                ->with('success', 'Donation request submitted successfully.');
        } catch (\Throwable $e) {
            report($e);
            return back()
                ->with('error', 'Donation Request Not Submitted, Please Try again.');
        }
    }

    
    /**
     * Show the thank page, if resourece created in storage.
     */
    public function thank()
    {
        return view('donor.thank');
    }

    /**
     * Display the specified resource.
     */
    public function application_status()
    {
        $donor = Donor::where('user_id', Auth::id())->first();

        return view('donor.show', compact('donor'));
    }

    /**
     * Display the Selected resource.
     */
    public function show(Donor $donor)
    {
        return view('donor.show', compact('donor'));
    }

    /**
     * Display a listing of the resource.
     */
    public function donor_request(Donor $donor)
    {
        $donors = Donor::where('approval_status', 'pending')
            ->orderBy('id', 'asc')
            ->paginate(5);

        return view('donor.donor_request', compact('donors'));
    }

    /**
     * Update the specified resource in storage if fails rollback.
     */
    public function approve(Donor $donor)
    {
        if ($donor->approval_status !== 'pending') {
            return redirect()
                ->route('donor.donor_request')
                ->with('error', 'This request is already processed.');
        }

        try {
            DB::transaction(function () use ($donor) {
                $donor->update(['approval_status' => 'approved']);

                Mail::to($donor->user->email)->queue(new DonorApprovedMail($donor));
            });

            return redirect()
                ->route('donor.donor_request')
                ->with('success', 'Donation approved.');
        } catch (\Throwable $e) {
            report($e);
            return redirect()
                ->route('donor.donor_request')
                ->with('error', 'Approval Failed Please Try again later');
        }
    }

    /**
     * Update the specified resource in storage if fails rollback.
     */
    public function reject(Donor $donor)
    {
        if ($donor->approval_status !== 'pending') {
            return redirect()
                ->route('donor.donor_request')
                ->with('error', 'This request is already processed.');
        }
        try {
            DB::transaction(function () use ($donor) {
                $donor->update(['approval_status' => 'rejected']);

                Mail::to($donor->user->email)->queue(new DonorRejectedMail($donor));
            });

            return redirect()
                ->route('donor.donor_request')
                ->with('error', 'Donation rejected.');
        } catch (\Throwable $e) {
            report($e);
            return redirect()
                ->route('donor.donor_request')
                ->with('error', 'Rejection Failed, Please Try again.');
        }
    }
}
