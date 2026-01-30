<x-mail::message>
# Donation Request Status Update

Dear **{{ $donor->user->name }}**,

Thank you for your willingness to donate blood. After careful review, we regret to inform you that we are unable to approve your donation request at this time.

## Application Details

<x-mail::panel>
**Donor ID:** {{ $donor->id }}

**Blood Type:** {{ $donor->blood_type }}

**Location:** {{ $donor->location }}

**Application Date:** {{ optional($donor->last_donation_date)->format('l, F d, Y') }}
</x-mail::panel>

## What This Means

This decision may be due to various factors including current health requirements, recent medical history, or temporary eligibility criteria. Please note that this is not a permanent restriction.

## Next Steps

- You may reapply
- Ensure you meet all eligibility criteria before reapplying
- Review our donation guidelines on our website

We truly appreciate your desire to help save lives through blood donation. Your willingness to contribute makes a difference.

If you have any questions about this decision or need clarification on eligibility requirements, please don't hesitate to contact our support team.

Best regards,<br>
**{{ config('mail.from.name')}} Team**<br>
Blood Donation Services

---

*This is an automated notification. Please do not reply to this email.*  
*For assistance, contact us at {{ config('mail.from.address') }}*
</x-mail::message>
