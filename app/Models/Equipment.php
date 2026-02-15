<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Equipment extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', // Assuming 'name' is a common field, not explicitly in snippet but needed for a model
        'description', // Assuming 'description' is a common field
        'price',
        'pricing_model',
        'is_active',
        'is_approved',
        'is_featured',
        'photos',
        'vendor_id', // Assuming foreign keys should be fillable
        'facility_id', // Assuming foreign keys should be fillable
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_approved' => 'boolean',
        'is_featured' => 'boolean',
        'price' => 'decimal:2',
        'photos' => 'array',
    ];

    /**
     * Scope a query to only include approved equipment.
     */
    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function facility(): BelongsTo
    {
        return $this->belongsTo(Facility::class);
    }

    public function bookingItems(): MorphMany
    {
        return $this->morphMany(BookingItem::class, 'bookingable');
    }
}
