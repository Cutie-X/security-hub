<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;

class SecurityAlertController extends Controller
{
    public function index()
    {
        // Show only medium and high severity events
        $alerts = AuditLog::whereIn('severity', ['medium', 'high'])
            ->latest()
            ->paginate(12);

        return view('admin.security-alerts.index', compact('alerts'));
    }
}