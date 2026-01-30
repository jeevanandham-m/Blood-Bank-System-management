<x-mail::message>
# Blood Request Approved

Dear **{{ $bloodrequest->user->name }}**,

Your blood request has been **approved**.
<x-mail::panel>
**Blood Type:** {{ $bloodrequest->requested_blood_type }}

**Quantity:** {{ $bloodrequest->quantity }} {{ $bloodrequest->quantity == 1 ? 'Unit' : 'Units' }}

**Location:** {{ $bloodrequest->location }}
</x-mail::panel>
Please visit the blood bank immediately to collect the blood. Bring the following:
- Valid government-issued ID
- This confirmation email
- Hospital requisition form

Thank you for your patience. We're here to help save lives.

Best regards,<br>
**{{ config('mail.from.name') }} Team**<br>
</x-mail::message>