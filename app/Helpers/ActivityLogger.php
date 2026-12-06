<?php

namespace App\Helpers;

use App\Models\AuditLog;

class ActivityLogger
{
    public static function log(
        string $eventType,
        ?string $description = null,
        string $severity = 'low'
    ): void {
        AuditLog::create([
            'user_id'     => auth()->id(),
            'event_type'  => $eventType,
            'description' => $description,
            'ip_address'  => request()->ip(),
            'user_agent'  => request()->userAgent(),
            'url'         => request()->fullUrl(),
            'method'      => request()->method(),
            'severity'    => $severity,
        ]);
    }
}