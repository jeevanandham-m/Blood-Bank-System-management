<x-mail::message>
# Blood Request Rejected

Dear **{{ $bloodrequest->user->name }}**,

We regret to inform you that we are **currently unable to fulfill** your blood request due to unavailability of the requested blood type.

<x-mail::panel>
**Blood Type:** {{ $bloodrequest->requested_blood_type }}  

**Quantity:** {{ $bloodrequest->quantity }} {{ $bloodrequest->quantity == 1 ? 'Unit' : 'Units' }}

**Location:** {{ $bloodrequest->location }}
</x-mail::panel>

## What We're Doing

- We have notified all registered donors with matching blood type
- Our team is actively searching for alternative sources
- You will be contacted immediately once blood becomes available

## Alternative Options

We recommend:
1. Contacting nearby blood banks
2. Reaching out to local donor communities
3. Using emergency blood donor hotlines

We sincerely apologize for the inconvenience and are working diligently to assist you.

Regards,<br>
**{{ config('mail.from.name') }} Team**<br>
</x-mail::message>