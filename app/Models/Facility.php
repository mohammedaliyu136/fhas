<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Facility extends Model
{
    use HasFactory;

    protected $fillable = [
        'vendor_id', // Assuming vendor_id is also fillable
        'name',
        'description',
        'address',
        'city',
        'state',
        'zip_code',
        'country',
        'latitude',
        'longitude',
        'contact_email',
        'contact_phone',
        'website',
        'capacity',
        'amenities',
        'pricing_model',
        'base_price',
        'rules',
        'photos',
        'is_active',
        'is_approved',
        'is_featured',
        'availability_schedule',
    ];

    protected $casts = [
        'photos' => 'array',
        'availability_schedule' => 'array',
        'is_active' => 'boolean',
        'base_price' => 'decimal:2',
        'is_approved' => 'boolean',
        'is_featured' => 'boolean',
    ];

    /**
     * Scope a query to only include approved facilities.
     */
    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function equipment(): HasMany
    {
        return $this->hasMany(Equipment::class);
    }

    public function bookingItems(): MorphMany
    {
        return $this->morphMany(BookingItem::class, 'bookingable');
    }
}
