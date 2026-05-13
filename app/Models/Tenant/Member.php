<?php

// app/Models/Tenant/Member.php
namespace App\Models\Tenant;

use App\Support\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Member extends Model
{
    use HasUuids, SoftDeletes, BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'branch_id',
        'family_id',
        'first_name',
        'last_name',
        'other_name',
        'email',
        'phone',
        'phone_alt',
        'gender',
        'date_of_birth',
        'marital_status',
        'occupation',
        'address',
        'city',
        'state',
        'country',
        'join_date',
        'status',
        'membership_type',
        'profile_photo',
        'notes',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'join_date'     => 'date',
    ];

    public function tenant()
    {
        return $this->belongsTo(\App\Models\Platform\Tenant::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function family()
    {
        return $this->belongsTo(MemberFamily::class, 'family_id');
    }

    public function departments()
    {
        return $this->belongsToMany(Department::class, 'department_member')
            ->withPivot('role', 'joined_at')
            ->withTimestamps();
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->other_name} {$this->last_name}");
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeInBranch($query, string $branchId)
    {
        return $query->where('branch_id', $branchId);
    }
}