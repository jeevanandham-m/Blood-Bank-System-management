<x-mail::message>

# URGENT BLOOD REQUIREMENT

Dear **{{ $bloodrequest->user->name }}**,

**URGENT NOTICE:** Blood is critically needed and you match the required blood type.

<x-mail::panel>
**Blood Type:** {{ $bloodrequest->requested_blood_type }}

**Quantity Needed:** {{ $bloodrequest->quantity }} {{ $bloodrequest->quantity == 1 ? 'Unit' : 'Units' }}

**Location:** {{ $bloodrequest->location }}

**Request Date:** {{ $bloodrequest->created_at->format('d M Y, h:i A') }}
</x-mail::panel>

## Your Help Can Save a Life

If you are available and eligible to donate, please visit the blood bank **as soon as possible**. Every minute counts in emergency situations.

Urgently,<br>
**{{ config('mail.from.name') }} Team**<br>
</x-mail::message>