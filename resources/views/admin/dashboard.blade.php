@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

<!-- Title -->
<div class="mb-8">
    <h2 class="text-4xl font-bold">Dashboard</h2>
    <p class="text-slate-400 mt-2">
        Welcome back, {{ auth()->user()->name }}
    </p>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">

    <!-- Total Users -->
    <div class="bg-black border border-slate-800 rounded-3xl p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-slate-400 text-sm uppercase tracking-wide">Total Users</p>
                <h3 class="text-4xl font-bold mt-3">{{ number_format($totalUsers) }}</h3>
            </div>
        </div>
    </div>

    <!-- Audit Logs -->
    <div class="bg-black border border-slate-800 rounded-3xl p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-slate-400 text-sm uppercase tracking-wide">Audit Logs</p>
                <h3 class="text-4xl font-bold mt-3">{{ number_format($totalAuditLogs) }}</h3>
            </div>
        </div>
    </div>

    <!-- Failed Logins -->
    <div class="bg-black border border-slate-800 rounded-3xl p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-slate-400 text-sm uppercase tracking-wide">Failed Logins</p>
                <h3 class="text-4xl font-bold mt-3 text-red-400">
                    {{ number_format($failedLogins) }}
                </h3>
            </div>
        </div>
    </div>

    <!-- Security Alerts -->
    <div class="bg-black border border-slate-800 rounded-3xl p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-slate-400 text-sm uppercase tracking-wide">Security Alerts</p>
                <h3 class="text-4xl font-bold mt-3 text-amber-400">
                    {{ number_format($securityAlerts) }}
                </h3>
            </div>
        </div>
    </div>
</div>

<!-- Activity Trend Chart -->
<div class="bg-black border border-slate-800 rounded-3xl p-8 mb-8">
    <div class="mb-6">
        <h3 class="text-2xl font-semibold text-white">
            Activity Trend
        </h3>
        <p class="text-slate-400 text-sm mt-1">
            Audit log activity over the last 7 days.
        </p>
    </div>

    <div class="h-80">
        <canvas id="activityTrendChart"></canvas>
    </div>
</div>

<!-- Severity Distribution Chart -->
<div class="bg-black border border-slate-800 rounded-3xl p-8 mb-8">
    <div class="mb-6">
        <h3 class="text-2xl font-semibold text-white">
            Severity Distribution
        </h3>
        <p class="text-slate-400 text-sm mt-1">
            Breakdown of low, medium, and high severity events.
        </p>
    </div>

    <div class="h-80">
        <canvas id="severityDistributionChart"></canvas>
    </div>
</div>

<!-- Lower Panels -->
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

    <!-- System Overview -->
    <div class="xl:col-span-2 bg-black border border-slate-800 rounded-3xl p-8 flex flex-col">
        <h3 class="text-2xl font-semibold mb-2">System Overview</h3>
        <p class="text-slate-400 text-sm mb-6">
            Security events overview will appear here.
        </p>

        <div class="space-y-3 flex-1 overflow-y-auto pr-2">
            @forelse ($recentActivities as $activity)
                <div class="p-4 rounded-2xl bg-slate-950 border border-slate-800">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="font-medium text-white">
                                {{ ucwords(str_replace('_', ' ', $activity->event_type)) }}
                            </p>
                            <p class="text-sm text-slate-400 mt-1">
                                {{ $activity->description }}
                            </p>
                        </div>

                        <div class="text-right shrink-0">
                            <span class="inline-flex px-2 py-1 rounded-lg text-xs font-medium
                                @if($activity->severity === 'high')
                                    bg-red-500/10 text-red-400
                                @elseif($activity->severity === 'medium')
                                    bg-amber-500/10 text-amber-400
                                @else
                                    bg-emerald-500/10 text-emerald-400
                                @endif
                            ">
                                {{ ucfirst($activity->severity) }}
                            </span>

                            <p class="text-xs text-slate-500 mt-2">
                                {{ $activity->created_at->format('M d, h:i A') }}
                            </p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-6 rounded-2xl bg-slate-950 border border-slate-800 text-center text-slate-500">
                    No recent activities found.
                </div>
            @endforelse
        </div>
    </div>

    <!-- Recent Alerts -->
    <div class="bg-black border border-slate-800 rounded-3xl p-8">
        <h3 class="text-2xl font-semibold mb-6">Recent Security Alerts</h3>

        <div class="space-y-4">
            @forelse ($recentAlerts as $alert)
                <div class="p-4 rounded-2xl bg-slate-950 border border-slate-800">
                    <p class="font-medium
                        @if($alert->severity === 'high')
                            text-red-400
                        @else
                            text-amber-400
                        @endif
                    ">
                        {{ ucwords(str_replace('_', ' ', $alert->event_type)) }}
                    </p>

                    <p class="text-sm text-slate-400 mt-1">
                        {{ $alert->description }}
                    </p>

                    <p class="text-xs text-slate-500 mt-2">
                        {{ $alert->created_at->format('M d, h:i A') }}
                    </p>
                </div>
            @empty
                <div class="p-4 rounded-2xl bg-slate-950 border border-slate-800">
                    <p class="font-medium text-emerald-400">No active alerts</p>
                    <p class="text-sm text-slate-400 mt-1">
                        Your system is currently secure.
                    </p>
                </div>
            @endforelse
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Activity Trend Chart
    const activityCanvas = document.getElementById('activityTrendChart');

    if (activityCanvas) {
        new Chart(activityCanvas, {
            type: 'line',
            data: {
                labels: @json($activityLabels),
                datasets: [{
                    label: 'Audit Logs',
                    data: @json($activityValues),
                    borderColor: '#6366f1',
                    backgroundColor: 'rgba(99, 102, 241, 0.15)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 3,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        labels: {
                            color: '#cbd5e1'
                        }
                    }
                },
                scales: {
                    x: {
                        ticks: {
                            color: '#94a3b8'
                        },
                        grid: {
                            color: 'rgba(148, 163, 184, 0.08)'
                        }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: '#94a3b8',
                            precision: 0
                        },
                        grid: {
                            color: 'rgba(148, 163, 184, 0.08)'
                        }
                    }
                }
            }
        });
    }

    // Severity Distribution Chart
    const severityCanvas = document.getElementById('severityDistributionChart');

    if (severityCanvas) {
        new Chart(severityCanvas, {
            type: 'doughnut',
            data: {
                labels: ['Low', 'Medium', 'High'],
                datasets: [{
                    data: [
                        {{ $lowSeverity }},
                        {{ $mediumSeverity }},
                        {{ $highSeverity }}
                    ],
                    backgroundColor: [
                        '#10b981',
                        '#f59e0b',
                        '#ef4444'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '65%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: '#cbd5e1',
                            padding: 20
                        }
                    }
                }
            }
        });
    }
});
</script>
@endpush