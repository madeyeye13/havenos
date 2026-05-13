<?php

// app/Models/Platform/TenantTheme.php
namespace App\Models\Platform;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class TenantTheme extends Model
{
    use HasUuids;

    protected $fillable = [
        'tenant_id',
        'palette_id',
        'font_id',
        'custom_accent',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function palette()
    {
        return $this->belongsTo(ThemePalette::class, 'palette_id');
    }

    public function font()
    {
        return $this->belongsTo(ThemeFont::class, 'font_id');
    }
}