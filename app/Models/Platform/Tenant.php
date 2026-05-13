<?php

// app/Models/Platform/Tenant.php
namespace App\Models\Platform;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Platform\Subscription;
use Illuminate\Notifications\Notifiable;

class Tenant extends Model
{
    use HasUuids, SoftDeletes, Notifiable;

    protected $fillable = [
        'name',
        'slug',
        'email',
        'phone',
        'country',
        'currency',
        'timezone',
        'logo',
        'settings',
        'status',
        'trial_ends_at',
    ];

    protected $casts = [
        'settings'      => 'array',
        'trial_ends_at' => 'datetime',
    ];

    // Notifiable needs to know which email to send to
    public function routeNotificationForMail(): string
    {
        return $this->email;
    }

    public function branches()
    {
        return $this->hasMany(\App\Models\Tenant\Branch::class);
    }

    public function users()
    {
        return $this->hasMany(\App\Models\Tenant\User::class);
    }

    public function theme()
    {
        return $this->hasOne(\App\Models\Platform\TenantTheme::class);
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    public function activeSubscription()
    {
        return $this->hasOne(Subscription::class)
            ->where('status', 'active')
            ->latest();
    }

    public function plan()
    {
        return $this->hasOneThrough(Plan::class, Subscription::class, 'tenant_id', 'id', 'id', 'plan_id');
    }

    public function domains()
    {
        return $this->hasMany(TenantDomain::class);
    }

    // Feature gating — checked via plan's feature list
    public function hasFeature(string $featureKey): bool
    {
        $subscription = $this->activeSubscription;
        if (! $subscription) return false;

        return $subscription->plan
            ->features()
            ->where('key', $featureKey)
            ->exists();
    }

    // Usage limit checking
    public function withinLimit(string $resource): bool
    {
        $limits = $this->activeSubscription?->plan->limits ?? [];
        $limit = $limits[$resource] ?? PHP_INT_MAX;

        return match($resource) {
            'branches'  => $this->branches()->count() < $limit,
            'members'   => $this->members()->count() < $limit,
            'users'     => $this->users()->count() < $limit,
            default     => true,
        };
    }

    public function isOnTrial(): bool
    {
        return $this->status === 'trial'
            && $this->trial_ends_at?->isFuture();
    }
}