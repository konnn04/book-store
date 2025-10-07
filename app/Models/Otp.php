<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Otp extends Model
{
    protected $fillable = [
        'phone',
        'code',
        'is_used',
        'created_at'
    ];

    protected $casts = [
        'is_used' => 'boolean',
        'created_at' => 'datetime',
    ];

    public $timestamps = false;

    /**
     * Check if OTP is expired (5 minutes)
     */
    public function isExpired()
    {
        if (!$this->created_at) {
            return true;
        }
        
        return Carbon::parse($this->created_at)->addMinutes(5)->isPast();
    }

    /**
     * Check if OTP is valid
     */
    public function isValid()
    {
        return !$this->is_used && !$this->isExpired();
    }

    /**
     * Mark OTP as used
     */
    public function markAsUsed()
    {
        $this->update(['is_used' => true]);
    }
}
