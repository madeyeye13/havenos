<?php

// app/Support/Tenancy/TenantContext.php
namespace App\Support\Tenancy;

use App\Models\Platform\Tenant;

class TenantContext
{
    private static ?Tenant $current = null;

    public static function set(Tenant $tenant): void
    {
        static::$current = $tenant;
    }

    public static function get(): ?Tenant
    {
        return static::$current;
    }

    public static function id(): ?string
    {
        return static::$current?->id;
    }

    public static function require(): Tenant
    {
        return static::$current ?? throw new \RuntimeException('No tenant in context.');
    }

    public static function clear(): void
    {
        static::$current = null;
    }
}