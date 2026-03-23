<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PropertyGallery extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_id', 'created_by', 'file_path', 'file_name',
        'file_type', 'mime_type', 'file_size', 'is_main', 'sort_order',
    ];

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->file_path);
    }

    public function isImage(): bool
    {
        return str_starts_with($this->file_type ?? '', 'image/');
    }

    public function isVideo(): bool
    {
        return str_starts_with($this->file_type ?? '', 'video/');
    }
}