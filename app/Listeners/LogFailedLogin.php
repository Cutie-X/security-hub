<?php

namespace App\Listeners;

use App\Models\AuditLog;
use Illuminate\Auth\Events\Failed;

class LogFailedLogin
{
    public function handle(Failed $event): void
    {
        AuditLog::create([
            'user_id'     => $event->user?->id,
            'event_type'  => 'login_failed',
            'description' => 'Failed login attempt for email: ' . request('email'),
            'ip_address'  => request()->ip(),
            'user_agent'  => request()->userAgent(),
            'url'         => request()->fullUrl(),
            'method'      => request()->method(),
            'severity'    => 'medium',
        ]);
    }
}