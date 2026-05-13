<?php

// app/Policies/Tenant/MemberPolicy.php
namespace App\Policies\Tenant;

use App\Models\Tenant\Member;
use App\Models\Tenant\User;
use App\Support\Enums\Permission;

class MemberPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can(Permission::MEMBER_VIEW);
    }

    public function view(User $user, Member $member): bool
    {
        return $user->can(Permission::MEMBER_VIEW)
            && $user->tenant_id === $member->tenant_id;
    }

    public function create(User $user): bool
    {
        return $user->can(Permission::MEMBER_CREATE);
    }

    public function update(User $user, Member $member): bool
    {
        return $user->can(Permission::MEMBER_EDIT)
            && $user->tenant_id === $member->tenant_id;
    }

    public function delete(User $user, Member $member): bool
    {
        return $user->can(Permission::MEMBER_DELETE)
            && $user->tenant_id === $member->tenant_id;
    }

    public function transfer(User $user, Member $member): bool
    {
        return $user->can(Permission::MEMBER_TRANSFER)
            && $user->tenant_id === $member->tenant_id;
    }

    public function import(User $user): bool
    {
        return $user->can(Permission::MEMBER_IMPORT);
    }

    public function export(User $user): bool
    {
        return $user->can(Permission::MEMBER_EXPORT);
    }
}