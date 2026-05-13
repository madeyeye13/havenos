<?php

// app/Support/Enums/Role.php
namespace App\Support\Enums;

// This is now a constants class only — NOT a backed enum
// Source of truth for built-in role slugs
// New roles are created in the database, not here

class Role
{
    // Platform built-in roles
    const PLATFORM_OWNER    = 'platform_owner';
    const PLATFORM_ADMIN    = 'platform_admin';
    const SUPPORT_STAFF     = 'support_staff';
    const BILLING_STAFF     = 'billing_staff';

    // Tenant built-in roles
    const HQ_ADMIN           = 'hq_admin';
    const REGIONAL_OVERSEER  = 'regional_overseer';
    const BRANCH_PASTOR      = 'branch_pastor';
    const FINANCE_OFFICER    = 'finance_officer';
    const DEPARTMENT_LEADER  = 'department_leader';
    const FOLLOWUP_WORKER    = 'followup_worker';
    const MEMBER             = 'member';

    // These are the only roles seeded by default
    // Any role beyond these is created by the platform owner
    // or by the tenant HQ Admin at runtime through the UI

    public static function platformRoles(): array
    {
        return [
            self::PLATFORM_OWNER,
            self::PLATFORM_ADMIN,
            self::SUPPORT_STAFF,
            self::BILLING_STAFF,
        ];
    }

    public static function tenantRoles(): array
    {
        return [
            self::HQ_ADMIN,
            self::REGIONAL_OVERSEER,
            self::BRANCH_PASTOR,
            self::FINANCE_OFFICER,
            self::DEPARTMENT_LEADER,
            self::FOLLOWUP_WORKER,
            self::MEMBER,
        ];
    }

    public static function isBuiltIn(string $role): bool
    {
        return in_array($role, [
            ...self::platformRoles(),
            ...self::tenantRoles(),
        ]);
    }
}