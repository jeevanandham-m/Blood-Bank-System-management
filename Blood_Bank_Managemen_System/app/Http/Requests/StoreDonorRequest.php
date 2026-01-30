<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Donor;
use Illuminate\Support\Facades\Auth;

class StoreDonorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check();
    }

    public function rules(): array
    {
        return [
            'donor_name' => 'required|string|min:3|max:255',
            'contact_number' => 'required|string|max:10',
            'blood_type' => 'required|string',
            'location' => 'required|string|max:255',
            'health_assessment' => 'required|array',
            'appointment_date' => 'required|date'
        ];
    }

    protected function passedValidation(): void
    {
        $lastDonation = Donor::where('user_id', Auth::id())
            ->where('approval_status', 'approved')
            ->latest('last_donation_date')
            ->first();

        if ($lastDonation && $lastDonation->last_donation_date) {
            $nextEligibleDate = $lastDonation->last_donation_date->copy()->addMonths(2);

            if (now()->lessThan($nextEligibleDate)) {
                redirect()
                    ->back()
                    ->with('error', 'you must wait 2 month before donate again')
                    ->throwResponse();
            }
        };
    }
}
