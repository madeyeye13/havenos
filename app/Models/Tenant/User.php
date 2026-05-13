<?php

namespace App\Models\Tenant;

use App\Support\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasUuids, SoftDeletes, Notifiable, HasRoles, BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'branch_id',
        'name',
        'email',
        'phone',
        'password',
        'is_platform_user',
        'invitation_token',
        'invitation_accepted_at',
        'two_factor_enabled',
        'two_factor_secret',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'invitation_token',
    ];

    protected $casts = [
        'email_verified_at'       => 'datetime',
        'invitation_accepted_at'  => 'datetime',
        'is_platform_user'        => 'boolean',
        'two_factor_enabled'      => 'boolean',
    ];

    public function tenant()
    {
        return $this->belongsTo(\App\Models\Platform\Tenant::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function isPlatformUser(): bool
    {
        return $this->is_platform_user === true;
    }

    public function hasAcceptedInvitation(): bool
    {
        return $this->invitation_accepted_at !== null;
    }
}