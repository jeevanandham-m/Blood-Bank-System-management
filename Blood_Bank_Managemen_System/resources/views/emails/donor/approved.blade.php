<x-mail::message>
# Donation Request Approved

Dear **{{ $donor->user->name }}**,

We are pleased to inform you that your blood donation request has been successfully approved.

## Donation Details

<x-mail::panel>
**Donor ID:** {{ $donor->id }}

**Blood Type:** {{ $donor->blood_type }}

**Location:** {{ $donor->location }}

**Donation Date:** {{ optional($donor->last_donation_date)->format('l, F d, Y') }}
</x-mail::panel>

## Next Steps

Please ensure you:
- Stay well-hydrated before your donation
- Have a light meal 2-3 hours prior
- Bring a valid ID and this confirmation
- Arrive 15 minutes before your scheduled time

Your contribution helps save lives and makes a meaningful difference in our community. We sincerely appreciate your generosity and commitment to helping others.

If you have any questions or need to reschedule, please don't hesitate to contact our support team.

Best regards,<br>
**{{ config('mail.from.name')}} Team**<br>
<small style="color: #718096;">Blood Donation Services</small>

---

<small style="color: #9CA3AF;">
This is an automated confirmation. Please do not reply to this email.  
For assistance, contact us at {{ config('mail.from.address') }}
</small>
</x-mail::message>