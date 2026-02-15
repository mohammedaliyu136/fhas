<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Vendor extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'business_name',
        'phone',
        'is_approved',
    ];

    public function initials(): string
    {
        return collect(explode(' ', $this->name))
            ->map(function ($segment) {
                return strtoupper(substr($segment, 0, 1));
            })
            ->take(2)
            ->join('');
    }

    /**
     * Scope a query to only include approved vendors.
     */
    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function facilities()
    {
        return $this->hasMany(Facility::class);
    }

    public function equipment()
    {
        return $this->hasMany(Equipment::class);
    }
}
