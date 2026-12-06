<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Summary Cards
        $totalUsers = User::count();

        $totalAuditLogs = AuditLog::count();

        $failedLogins = AuditLog::where('event_type', 'login_failed')
            ->count();

        $securityAlerts = AuditLog::whereIn('severity', ['medium', 'high'])
            ->count();

        // Recent Activity
        $recentActivities = AuditLog::latest()
            ->take(10)
            ->get();

        // Recent Alerts
        $recentAlerts = AuditLog::whereIn('severity', ['medium', 'high'])
            ->latest()
            ->take(5)
            ->get();

        // Activity Trend (Last 7 Days)
        $activityTrend = AuditLog::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as total')
            )
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Build labels and values, including days with zero activity
        $activityLabels = [];
        $activityValues = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $label = now()->subDays($i)->format('M d');

            $record = $activityTrend->firstWhere('date', $date);

            $activityLabels[] = $label;
            $activityValues[] = $record ? (int) $record->total : 0;
        }

        // Severity Distribution
        $lowSeverity = AuditLog::where('severity', 'low')
            ->count();

        $mediumSeverity = AuditLog::where('severity', 'medium')
            ->count();

        $highSeverity = AuditLog::where('severity', 'high')
            ->count();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalAuditLogs',
            'failedLogins',
            'securityAlerts',
            'recentActivities',
            'recentAlerts',
            'activityLabels',
            'activityValues',
            'lowSeverity',
            'mediumSeverity',
            'highSeverity'
        ));
    }
}