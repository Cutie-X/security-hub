<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;

class ReportController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();

        $totalAuditLogs = AuditLog::count();

        $failedLogins = AuditLog::where('event_type', 'login_failed')
            ->count();

        $securityAlerts = AuditLog::whereIn('severity', ['medium', 'high'])
            ->count();

        $recentReports = AuditLog::latest()
            ->take(10)
            ->get();

        return view('admin.reports.index', compact(
            'totalUsers',
            'totalAuditLogs',
            'failedLogins',
            'securityAlerts',
            'recentReports'
        ));
    }
}