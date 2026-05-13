<?php

// app/Policies/Tenant/BranchPolicy.php
namespace App\Policies\Tenant;

use App\Models\Tenant\Branch;
use App\Models\Tenant\User;
use App\Support\Enums\Permission;

class BranchPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can(Permission::BRANCH_VIEW);
    }

    public function view(User $user, Branch $branch): bool
    {
        return $user->can(Permission::BRANCH_VIEW)
            && $user->tenant_id === $branch->tenant_id;
    }

    public function create(User $user): bool
    {
        return $user->can(Permission::BRANCH_CREATE);
    }

    public function update(User $user, Branch $branch): bool
    {
        return $user->can(Permission::BRANCH_EDIT)
            && $user->tenant_id === $branch->tenant_id;
    }

    public function delete(User $user, Branch $branch): bool
    {
        return $user->can(Permission::BRANCH_DELETE)
            && $user->tenant_id === $branch->tenant_id;
    }
}