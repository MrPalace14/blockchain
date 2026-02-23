<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation_invitation extends Model
{
        protected $fillable = [
        'matriculation_number',
        'email',
        'registration_token',
        'token_expires_at',
        'token_used',
    ];

    // Optionally, you can specify hidden fields for security, such as the registration token if you don't want it exposed
    protected $hidden = [
        'registration_token',
    ];

    // You might also want to cast attributes like timestamps
    protected $casts = [
        'token_expires_at' => 'datetime', // Ensures token_expires_at is cast to a Carbon instance
    ];
}
