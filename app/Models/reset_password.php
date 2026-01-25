<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class reset_password extends Model
{
    protected $fillable = [
        'email',
        'token',
        'used_at',
        'expires_at'
    ];

    protected $table = 'reset_passwords';
    protected static function booted()
    {
        static::creating(function ($model) {
            $model->expires_at = now()->addMinutes(15);
        });
    }
}
