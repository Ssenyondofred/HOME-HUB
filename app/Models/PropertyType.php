<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PropertyType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'created_by',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Optional: accessor for display
    public function getCreatedByNameAttribute(): string
    {
        return $this->creator?->fullName() ?? 'System';
    }


      public function properties()
    {
        return $this->hasMany(Property::class, 'type_id', 'id');
    }


}