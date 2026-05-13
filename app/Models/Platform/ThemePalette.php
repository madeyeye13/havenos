<?php

// app/Models/Platform/ThemePalette.php
namespace App\Models\Platform;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ThemePalette extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'is_active',
        'is_platform_default',
    ];

    protected $casts = [
        'is_active'            => 'boolean',
        'is_platform_default'  => 'boolean',
    ];

    public function tokens()
    {
        return $this->hasMany(ThemePaletteToken::class, 'palette_id')
            ->orderBy('sort_order');
    }

    public function tenantThemes()
    {
        return $this->hasMany(TenantTheme::class, 'palette_id');
    }

    // Returns all tokens as a keyed array — ready for CSS variable injection
    // ['color-primary' => ['light' => '#014BAA', 'dark' => '#3a7bd5']]
    public function tokensAsMap(): array
{
    return $this->tokens
        ->keyBy('token')
        ->map(fn($t) => [
            'light' => $t->light_value,   // read from light_value column
            'dark'  => $t->dark_value,    // read from dark_value column
            'label' => $t->label,
        ])
        ->toArray();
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