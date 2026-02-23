<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Carbon\Carbon;

class RegistrationInvitation extends Model
{
    protected $fillable = [
        'matriculation_number',
        'email',
        'registration_token',
        'token_expires_at',
        'token_used'
    ];

    protected $casts = [
        'token_expires_at' => 'datetime',
        'token_used' => 'boolean'
    ];

    /**
     * Generate a unique registration token
     */
    public static function generateToken()
    {
        return Str::random(60);
    }

    /**
     * Check if token is expired
     */
    public function isExpired()
    {
        return Carbon::now()->greaterThan($this->token_expires_at);
    }

    /**
     * Check if token is valid (not expired and not used)
     */
    public function isValid()
    {
        return !$this->token_used && !$this->isExpired();
    }

    /**
     * Get the registration URL
     */
    public function getRegistrationUrl()
    {
        return route('register.token', ['token' => $this->registration_token]);
    }
}