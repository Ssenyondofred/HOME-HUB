<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Property extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'type_id', 'owner_id', 'created_by', 'village_id',
        'location_description', 'units', 'rooms', 'rent_fee', 'fee_duration_days',
        'description', 'display_image', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'rent_fee'  => 'decimal:2',
    ];

    public function type(): BelongsTo
    {
        return $this->belongsTo(PropertyType::class, 'type_id');
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function village(): BelongsTo
    {
        return $this->belongsTo(Village::class);
    }

    public function amenities(): BelongsToMany
    {
        return $this->belongsToMany(Amenity::class, 'property_amenities')
                    ->withTimestamps();
    }

    public function gallery(): HasMany
    {
        return $this->hasMany(PropertyGallery::class);
    }

    // Helper: monthly rent equivalent
    public function getMonthlyRentAttribute(): ?float
    {
        if (!$this->rent_fee) return null;
        return $this->rent_fee * (30 / $this->fee_duration_days);
    }
}