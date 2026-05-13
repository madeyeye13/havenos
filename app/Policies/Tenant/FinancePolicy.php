<?php

// app/Policies/Tenant/FinancePolicy.php
namespace App\Policies\Tenant;

use App\Models\Tenant\User;
use App\Support\Enums\Permission;

class FinancePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can(Permission::FINANCE_VIEW);
    }

    public function record(User $user): bool
    {
        return $user->can(Permission::FINANCE_RECORD);
    }

    public function update(User $user): bool
    {
        return $user->can(Permission::FINANCE_EDIT);
    }

    public function delete(User $user): bool
    {
        return $user->can(Permission::FINANCE_DELETE);
    }

    public function report(User $user): bool
    {
        return $user->can(Permission::FINANCE_REPORT);
    }

    public function export(User $user): bool
    {
        return $user->can(Permission::FINANCE_EXPORT);
    }
}