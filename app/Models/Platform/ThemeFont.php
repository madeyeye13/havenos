<?php

// app/Models/Platform/ThemeFont.php
namespace App\Models\Platform;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ThemeFont extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'heading_font',
        'body_font',
        'google_fonts_url',
        'heading_stack',
        'body_stack',
        'is_active',
        'is_platform_default',
    ];

    protected $casts = [
        'is_active'           => 'boolean',
        'is_platform_default' => 'boolean',
    ];

    public function tenantThemes()
    {
        return $this->hasMany(TenantTheme::class, 'font_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public static function platformDefault(): ?self
    {
        return static::where('is_platform_default', true)
            ->where('is_active', true)
            ->first();
    }
}