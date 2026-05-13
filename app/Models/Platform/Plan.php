<?php

namespace App\Models\Platform;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    use HasUuids;

    protected $fillable = [
        'name',
        'slug',
        'price_monthly',
        'price_yearly',
        'currency',
        'limits',
        'is_active',
    ];

    protected $casts = [
        'limits'     => 'array',
        'is_active'  => 'boolean',
        'price_monthly' => 'integer',
        'price_yearly'  => 'integer',
    ];

    public function features()
    {
        return $this->belongsToMany(Feature::class, 'feature_plan')
            ->withPivot('config')
            ->withTimestamps();
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    public function getLimit(string $resource): int
    {
        return $this->limits[$resource] ?? PHP_INT_MAX;
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}