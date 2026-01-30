<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreBloodInventoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'donor_id' => 'required|exists:donors,id',
            'blood_type' => 'required|string|in:O+,O-,A+,A-,B+,B-,AB+,AB-',
            'quantity' => 'required|integer|min:1|max:1',
        ];
    }

    public function messages():array
    {
        return [
            'donor_id.exists' => 'The donor ID does not match any Donor',
            'quantity.max' => 'The Quanity should not be more than 2 units'
        ];
    }
}
