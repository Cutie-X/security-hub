@extends('layouts.admin')

@section('title', 'Security Alerts')

@section('content')
<div class="space-y-6">

    <!-- Page Header -->
    <div>
        <h1 class="text-4xl font-bold text-white">Security Alerts</h1>
        <p class="text-slate-400 mt-2">
            Monitor suspicious activities and high-risk security events.
        </p>
    </div>

    <!-- Alerts Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        @forelse ($alerts as $alert)
            <div class="bg-black border border-slate-800 rounded-3xl p-6 hover:border-slate-700 transition">

                <!-- Header -->
                <div class="flex items-start justify-between gap-4 mb-4">
                    <div class="flex-1 min-w-0">
                        <h3 class="text-2xl font-bold text-white">
                            {{ ucwords(str_replace('_', ' ', $alert->event_type)) }}
                        </h3>

                        <p class="text-sm text-slate-500 mt-2">
                            {{ $alert->created_at->format('M d, Y h:i A') }}
                        </p>
                    </div>

                    <!-- Severity Badge -->
                    <span class="inline-flex items-center justify-center shrink-0
                        px-5 py-3 rounded-xl text-sm font-semibold min-w-[110px]
                        border
                        @if($alert->severity === 'high')
                            bg-red-500/10 text-red-400 border-red-500/20
                        @else
                            bg-amber-500/10 text-amber-400 border-amber-500/20
                        @endif
                    ">
                        {{ ucfirst($alert->severity) }}
                    </span>
                </div>

                <!-- Description -->
                <p class="text-slate-300 leading-relaxed text-base">
                    {{ $alert->description }}
                </p>

                <!-- IP Address -->
                <div class="mt-6 pt-4 border-t border-slate-800">
                    <p class="text-xs uppercase tracking-wider text-slate-500">
                        IP Address
                    </p>

                    <p class="text-lg text-slate-200 mt-2 font-medium">
                        {{ $alert->ip_address }}
                    </p>
                </div>
            </div>
        @empty
            <div class="lg:col-span-2 bg-black border border-slate-800 rounded-3xl p-12 text-center">
                <h3 class="text-2xl font-semibold text-emerald-400">
                    No Security Alerts
                </h3>

                <p class="text-slate-400 mt-2">
                    Your system is currently secure.
                </p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if ($alerts->hasPages())
        <div class="bg-black border border-slate-800 rounded-3xl p-6">
            {{ $alerts->links() }}
        </div>
    @endif

</div>
@endsection