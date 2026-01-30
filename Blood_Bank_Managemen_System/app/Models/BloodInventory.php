<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BloodInventory extends Model
{
    use HasFactory;

    protected $fillable = [
        'blood_type',
        'quantity',
        'donated_at',
        'expires_at',
        'status',
    ];

    protected $casts = [
        'donated_at' => 'date',
        'expires_at' => 'date',
    ];
}
