<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class password_reset_otps extends Model
{
    protected $fillable = [
        'email',
        'otp_hash',
        'expires_at',
        'attempts'
    ];

    protected $casts = [
        'expires_at' => 'datetime'
    ];
}
