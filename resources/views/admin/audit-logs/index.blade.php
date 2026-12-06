@extends('layouts.admin')

@section('title', 'Audit Logs')

@section('content')
<div class="space-y-6">

    <!-- Page Header -->
    <div>
        <h1 class="text-4xl font-bold text-white">Audit Logs</h1>
        <p class="text-slate-400 mt-2">
            Monitor and review all recorded system activities.
        </p>
    </div>

    <!-- Filters -->
    <div class="bg-black border border-slate-800 rounded-3xl p-6">
        <form method="GET"
              action="{{ route('admin.audit-logs.index') }}"
              class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <!-- Search -->
            <div>
                <label class="block text-sm text-slate-400 mb-2">Search</label>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search event, description, or IP..."
                    class="w-full rounded-xl bg-slate-950 border border-slate-800
                           text-white placeholder-slate-500
                           focus:ring-2 focus:ring-indigo-500
                           focus:border-indigo-500"
                >
            </div>

            <!-- Severity Filter -->
            <div>
                <label class="block text-sm text-slate-400 mb-2">Severity</label>
                <select
                    name="severity"
                    class="w-full rounded-xl bg-slate-950 border border-slate-800
                           text-white focus:ring-2 focus:ring-indigo-500
                           focus:border-indigo-500"
                >
                    <option value="">All Severities</option>
                    <option value="low" {{ request('severity') === 'low' ? 'selected' : '' }}>
                        Low
                    </option>
                    <option value="medium" {{ request('severity') === 'medium' ? 'selected' : '' }}>
                        Medium
                    </option>
                    <option value="high" {{ request('severity') === 'high' ? 'selected' : '' }}>
                        High
                    </option>
                </select>
            </div>

            <!-- Actions -->
            <div class="flex items-end gap-3">
                <button
                    type="submit"
                    class="px-5 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-500
                           text-white font-medium transition"
                >
                    Filter
                </button>

                <a
                    href="{{ route('admin.audit-logs.index') }}"
                    class="px-5 py-3 rounded-xl bg-slate-800 hover:bg-slate-700
                           text-white font-medium transition"
                >
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Logs Table -->
    <div class="bg-black border border-slate-800 rounded-3xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full table-fixed">
                <!-- Table Header -->
                <thead class="bg-slate-950 border-b border-slate-800">
                    <tr>
                        <th class="w-1/6 px-6 py-4 text-center align-middle text-xs font-semibold uppercase tracking-wider text-slate-400">
                            Event
                        </th>
                        <th class="w-2/6 px-6 py-4 text-center align-middle text-xs font-semibold uppercase tracking-wider text-slate-400">
                            Description
                        </th>
                        <th class="w-1/6 px-6 py-4 text-center align-middle text-xs font-semibold uppercase tracking-wider text-slate-400">
                            IP Address
                        </th>
                        <th class="w-1/6 px-6 py-4 text-center align-middle text-xs font-semibold uppercase tracking-wider text-slate-400">
                            Severity
                        </th>
                        <th class="w-1/6 px-6 py-4 text-center align-middle text-xs font-semibold uppercase tracking-wider text-slate-400">
                            Date
                        </th>
                    </tr>
                </thead>

                <!-- Table Body -->
                <tbody class="divide-y divide-slate-800">
                    @forelse ($logs as $log)
                        <tr class="hover:bg-slate-950/50 transition">
                            <!-- Event -->
                            <td class="w-1/6 px-6 py-4 align-middle">
                                <div class="w-full flex justify-center items-center text-center">
                                    <span class="text-white font-medium">
                                        {{ ucwords(str_replace('_', ' ', $log->event_type)) }}
                                    </span>
                                </div>
                            </td>

                            <!-- Description -->
                            <td class="w-2/6 px-6 py-4 align-middle">
                                <div class="w-full flex justify-center items-center text-center">
                                    <span class="text-slate-300 break-words">
                                        {{ $log->description }}
                                    </span>
                                </div>
                            </td>

                            <!-- IP Address -->
                            <td class="w-1/6 px-6 py-4 align-middle">
                                <div class="w-full flex justify-center items-center text-center">
                                    <span class="text-slate-400">
                                        {{ $log->ip_address }}
                                    </span>
                                </div>
                            </td>

                            <!-- Severity -->
                            <td class="w-1/6 px-6 py-4 align-middle">
                                <div class="w-full flex justify-center items-center">
                                    <span class="inline-flex px-3 py-1 rounded-lg text-xs font-semibold
                                        @if($log->severity === 'high')
                                            bg-red-500/10 text-red-400
                                        @elseif($log->severity === 'medium')
                                            bg-amber-500/10 text-amber-400
                                        @else
                                            bg-emerald-500/10 text-emerald-400
                                        @endif
                                    ">
                                        {{ ucfirst($log->severity) }}
                                    </span>
                                </div>
                            </td>

                            <!-- Date -->
                            <td class="w-1/6 px-6 py-4 align-middle">
                                <div class="w-full flex justify-center items-center text-center">
                                    <span class="text-slate-400 whitespace-nowrap">
                                        {{ $log->created_at->format('M d, Y h:i A') }}
                                    </span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-slate-500">
                                No audit logs found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if ($logs->hasPages())
            <div class="px-6 py-4 border-t border-slate-800 bg-slate-950">
                {{ $logs->links() }}
            </div>
        @endif
    </div>

</div>
@endsection