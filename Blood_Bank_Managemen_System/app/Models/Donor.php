<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donor extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'user_id',
        'donor_name',
        'contact_number',
        'blood_type',
        'location',
        'health_assessment',
        'appointment_date',
        'approval_status',
        'last_donation_date',
    ];

    protected $casts = [
        'health_assessment' => 'array',
        'appointment_date' => 'date',
        'last_donation_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function donationHistories()
    {
        return $this->hasMany(DonationHistory::class);
    }
}
