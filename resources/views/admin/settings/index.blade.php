@extends('layouts.admin')

@section('title', 'Settings')

@section('content')
<div class="space-y-6">

    <!-- Page Header -->
    <div>
        <h1 class="text-4xl font-bold text-white">Settings</h1>
        <p class="text-slate-400 mt-2">
            View system configuration and application information.
        </p>
    </div>

    <!-- Settings Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- Application Settings -->
        <div class="bg-black border border-slate-800 rounded-3xl p-8">
            <h2 class="text-2xl font-semibold text-white mb-6">
                Application Settings
            </h2>

            <div class="space-y-5">
                <div>
                    <p class="text-xs uppercase tracking-wider text-slate-500">
                        System Name
                    </p>
                    <p class="text-lg text-white mt-1">
                        {{ $settings['system_name'] }}
                    </p>
                </div>

                <div>
                    <p class="text-xs uppercase tracking-wider text-slate-500">
                        Version
                    </p>
                    <p class="text-lg text-white mt-1">
                        {{ $settings['version'] }}
                    </p>
                </div>

                <div>
                    <p class="text-xs uppercase tracking-wider text-slate-500">
                        Contact Email
                    </p>
                    <p class="text-lg text-white mt-1 break-all">
                        {{ $settings['contact_email'] }}
                    </p>
                </div>

                <div>
                    <p class="text-xs uppercase tracking-wider text-slate-500">
                        Timezone
                    </p>
                    <p class="text-lg text-white mt-1">
                        {{ $settings['timezone'] }}
                    </p>
                </div>
            </div>
        </div>

        <!-- System Information -->
        <div class="bg-black border border-slate-800 rounded-3xl p-8">
            <h2 class="text-2xl font-semibold text-white mb-6">
                System Information
            </h2>

            <div class="space-y-5">
                <div>
                    <p class="text-xs uppercase tracking-wider text-slate-500">
                        Environment
                    </p>
                    <p class="text-lg text-white mt-1">
                        {{ ucfirst($settings['environment']) }}
                    </p>
                </div>

                <div>
                    <p class="text-xs uppercase tracking-wider text-slate-500">
                        PHP Version
                    </p>
                    <p class="text-lg text-white mt-1">
                        {{ $settings['php_version'] }}
                    </p>
                </div>

                <div>
                    <p class="text-xs uppercase tracking-wider text-slate-500">
                        Laravel Version
                    </p>
                    <p class="text-lg text-white mt-1">
                        {{ $settings['laravel_version'] }}
                    </p>
                </div>

                <div>
                    <p class="text-xs uppercase tracking-wider text-slate-500">
                        Server Time
                    </p>
                    <p class="text-lg text-white mt-1">
                        {{ now()->format('M d, Y h:i A') }}
                    </p>
                </div>
            </div>
        </div>

    </div>

    <!-- Notice -->
    <div class="bg-indigo-500/10 border border-indigo-500/20 rounded-3xl p-6">
        <h3 class="text-lg font-semibold text-indigo-300">
            Configuration Notice
        </h3>
        <p class="text-slate-300 mt-2 leading-relaxed">
            These settings are currently displayed as read-only system information.
            In future updates, administrators can be allowed to edit and save these
            values directly from this page.
        </p>
    </div>

</div>
@endsection