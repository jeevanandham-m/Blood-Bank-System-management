<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBloodRequests;
use App\Mail\BloodRequestApprovedMail;
use App\Mail\BloodRequestRejectedMail;
use App\Mail\UrgentBloodRequiredMail;
use App\Models\BloodInventory;
use App\Models\BloodRequest;
use App\Models\Donor;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class BloodRequestController extends Controller
{
    /**
     * Disply a form to create a new resource
     */
    public function create()
    {
        return view('blood_request.create');
    }

    /**
     * Stored a new resource in storage
     */
    public function  store(StoreBloodRequests $request)
    {
        $validated = $request->validated();

        try {
            DB::transaction(function () use ($validated) {
                $validated['user_id'] = Auth::id();
                BloodRequest::create($validated);
            });

            return back()
                ->with('success', 'Blood request submitted successfully');
        } catch (\Throwable $e) {
            report($e);
            return back()
                ->with('error', 'Blood request not Submitted, Try again.');
        }
    }

    /**
     * display the Requests history
     */
    public function history()
    {
        $requests = BloodRequest::where('user_id', Auth::id())
            ->latest()
            ->paginate(5);

        return view('blood_request.history', compact('requests'));
    }

    /**
     * Display all request to admin
     */
    public function adminindex()
    {
        $requests = BloodRequest::with('user')
            ->where('request_status', 'pending')
            ->paginate(5);

        return view('blood_request.admin_index', compact('requests'));
    }

    /**
     * Update a specific resource
     */
    public function approve(BloodRequest $bloodrequest)
    {
        try {
            DB::transaction(function () use ($bloodrequest) {
                $requiredQty = $bloodrequest->quantity;

                $availableBlood = BloodInventory::where('blood_type', $bloodrequest->requested_blood_type)
                    ->where('status', 'available')
                    ->whereDate('expires_at', '>=', Carbon::today())
                    ->orderBy('expires_at')
                    ->limit($requiredQty)
                    ->lockForUpdate()
                    ->get();
                if ($availableBlood->count() < $requiredQty) {
                    return back()->with('error', 'Insufficient Blood quantity, Approval cannot processed.');
                }

                foreach ($availableBlood as $blood) {
                    $blood->update(['status' => 'used']);
                }

                if ($bloodrequest->user && $bloodrequest->user->email) {
                    Mail::to($bloodrequest->user->email)
                        ->queue(new BloodRequestApprovedMail($bloodrequest));
                }

                $this->notifyDonors($bloodrequest);

                $bloodrequest->update(['request_status' => 'approved']);
            });
            return back()
                ->with('success', 'Request Approved successfully');
        } catch (\Throwable $e) {
            report($e);
            return back()->with('error', 'Request not approved, Try again.');
        }
    }

    /**
     * Update a specific resource
     */
    public function reject(BloodRequest $bloodrequest)
    {
        try {
            $bloodrequest->update(['request_status' => 'rejected']);

            if ($bloodrequest->user && $bloodrequest->user->email) {
                Mail::to($bloodrequest->user->email)
                    ->queue(new BloodRequestRejectedMail($bloodrequest));
            }

            $this->notifyDonors($bloodrequest);

            return back()->with('error', 'Blood request rejected');
        } catch (\Throwable $e) {
            return back()->with('error', 'request Not rejected, Try again.');
        }
    }

    /**
     * Send mail to all matchs resource
     */
    private function notifyDonors(BloodRequest $bloodrequest)
    {
        $donors = Donor::with('user')
            ->where('blood_type', $bloodrequest->requested_blood_type)
            ->where('location', $bloodrequest->location)
            ->where('approval_status', 'approved')
            ->get();

        if ($donors->isEmpty()) {
            Log::info("No Donors found for Request #{$bloodrequest->id}");
            return;
        }

        foreach ($donors as $donor) {
            if (!$donor->user || !$donor->user->email) {
                Log::warning("Skinped donor #{$donor->id}: email or user missing");
                continue;
            }

            try {
                Mail::to($donor->user->email)
                    ->queue(new UrgentBloodRequiredMail($bloodrequest));
            } catch (\Throwable $e) {
                Log::error("Failed Send email for donor #{$donor->id}:" . $e->getMessage());
            }
        }
    }
}
