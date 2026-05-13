<?php

// app/Support/Traits/HasAuditLog.php
namespace App\Support\Traits;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

trait HasAuditLog
{
    protected static function bootHasAuditLog(): void
    {
        foreach (['created', 'updated', 'deleted'] as $event) {
            static::$event(function ($model) use ($event) {
                AuditLog::create([
                    'tenant_id'      => $model->tenant_id ?? null,
                    'user_id'        => Auth::id(),
                    'event'          => $event,
                    'auditable_type' => get_class($model),
                    'auditable_id'   => $model->getKey(),
                    'old_values'     => $event === 'updated' ? $model->getOriginal() : null,
                    'new_values'     => $event === 'deleted' ? null : $model->getAttributes(),
                    'ip_address'     => request()->ip(),
                    'user_agent'     => request()->userAgent(),
                    'url'            => request()->fullUrl(),
                ]);
            });
        }
    }
}