<?php

// app/Models/Tenant/Branch.php
namespace App\Models\Tenant;

use App\Support\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Branch extends Model
{
    use HasUuids, SoftDeletes, BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'parent_branch_id',
        'name',
        'slug',
        'type',
        'country',
        'city',
        'address',
        'timezone',
        'currency',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function tenant()
    {
        return $this->belongsTo(\App\Models\Platform\Tenant::class);
    }

    public function parent()
    {
        return $this->belongsTo(Branch::class, 'parent_branch_id');
    }

    public function children()
    {
        return $this->hasMany(Branch::class, 'parent_branch_id');
    }

    public function departments()
    {
        return $this->hasMany(Department::class);
    }

    public function members()
    {
        return $this->hasMany(Member::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function isHeadquarters(): bool
    {
        return $this->type === 'hq';
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}