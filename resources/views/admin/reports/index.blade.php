@extends('layouts.admin')

@section('title', 'Reports')

@section('content')
<div class="space-y-6">

    <!-- Page Header -->
    <div class="flex items-start justify-between gap-4">
        <div>
            <h1 class="text-4xl font-bold text-white">Reports</h1>
            <p class="text-slate-400 mt-2">
                System summary and security statistics overview.
            </p>
        </div>

        <div class="bg-black border border-slate-800 rounded-2xl px-4 py-3">
            <p class="text-xs uppercase tracking-wider text-slate-500">
                Generated
            </p>
            <p class="text-sm text-slate-300 mt-1">
                {{ now()->format('M d, Y h:i A') }}
            </p>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">

        <!-- Total Users -->
        <div class="bg-black border border-slate-800 rounded-3xl p-6">
            <p class="text-slate-400 text-sm uppercase tracking-wide">Total Users</p>
            <h3 class="text-4xl font-bold mt-3 text-white">
                {{ number_format($totalUsers) }}
            </h3>
        </div>

        <!-- Audit Logs -->
        <div class="bg-black border border-slate-800 rounded-3xl p-6">
            <p class="text-slate-400 text-sm uppercase tracking-wide">Audit Logs</p>
            <h3 class="text-4xl font-bold mt-3 text-white">
                {{ number_format($totalAuditLogs) }}
            </h3>
        </div>

        <!-- Failed Logins -->
        <div class="bg-black border border-slate-800 rounded-3xl p-6">
            <p class="text-slate-400 text-sm uppercase tracking-wide">Failed Logins</p>
            <h3 class="text-4xl font-bold mt-3 text-red-400">
                {{ number_format($failedLogins) }}
            </h3>
        </div>

        <!-- Security Alerts -->
        <div class="bg-black border border-slate-800 rounded-3xl p-6">
            <p class="text-slate-400 text-sm uppercase tracking-wide">Security Alerts</p>
            <h3 class="text-4xl font-bold mt-3 text-amber-400">
                {{ number_format($securityAlerts) }}
            </h3>
        </div>
    </div>

    <!-- Recent Report Entries -->
    <div class="bg-black border border-slate-800 rounded-3xl p-8">
        <div class="mb-6">
            <h2 class="text-2xl font-semibold text-white">Recent Activity Summary</h2>
            <p class="text-slate-400 text-sm mt-1">
                Latest recorded events in the system.
            </p>
        </div>

        <div class="space-y-4">
            @forelse ($recentReports as $report)
                <div class="p-4 rounded-2xl bg-slate-950 border border-slate-800">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="font-medium text-white">
                                {{ ucwords(str_replace('_', ' ', $report->event_type)) }}
                            </p>
                            <p class="text-sm text-slate-400 mt-1">
                                {{ $report->description }}
                            </p>
                        </div>

                        <div class="text-right shrink-0">
                            <span class="inline-flex px-3 py-1 rounded-lg text-xs font-semibold
                                @if($report->severity === 'high')
                                    bg-red-500/10 text-red-400
                                @elseif($report->severity === 'medium')
                                    bg-amber-500/10 text-amber-400
                                @else
                                    bg-emerald-500/10 text-emerald-400
                                @endif
                            ">
                                {{ ucfirst($report->severity) }}
                            </span>

                            <p class="text-xs text-slate-500 mt-2">
                                {{ $report->created_at->format('M d, h:i A') }}
                            </p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-6 rounded-2xl bg-slate-950 border border-slate-800 text-center text-slate-500">
                    No report data available.
                </div>
            @endforelse
        </div>
    </div>

</div>
@endsection