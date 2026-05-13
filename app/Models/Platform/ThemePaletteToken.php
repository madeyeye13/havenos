<?php

namespace App\Models\Platform;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class ThemePaletteToken extends Model
{
    use HasUuids;

    protected $fillable = [
        'palette_id',
        'token',
        'light_value',   // matches the migration column name
        'dark_value',    // matches the migration column name
        'label',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    public function palette()
    {
        return $this->belongsTo(ThemePalette::class, 'palette_id');
    }
}