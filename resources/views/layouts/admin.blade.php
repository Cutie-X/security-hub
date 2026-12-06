<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Security Hub')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-950 text-white min-h-screen">

    <div class="flex min-h-screen">

        <!-- Sidebar -->
        <aside class="w-72 min-w-72 max-w-72 flex-shrink-0 bg-black border-r border-slate-800 hidden lg:flex flex-col">

            <!-- Logo -->
            <div class="px-6 py-6 border-b border-slate-800">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-indigo-500/10 border border-indigo-500/20 flex items-center justify-center">
                        <svg class="w-7 h-7 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 3l7 4v5c0 5-3.5 8-7 9-3.5-1-7-4-7-9V7l7-4z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold tracking-wide">SECURITY HUB</h1>
                        <p class="text-xs text-indigo-400 uppercase tracking-widest">Admin Panel</p>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 px-4 py-6 space-y-2">

                <!-- Dashboard -->
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl border transition
                   {{ request()->routeIs('admin.dashboard')
                        ? 'bg-indigo-600/20 text-white border-indigo-500/30 shadow-lg shadow-indigo-500/10'
                        : 'text-slate-300 border-transparent hover:bg-slate-800 hover:text-white' }}">
                    Dashboard
                </a>

                <!-- Audit Logs -->
                <a href="{{ route('admin.audit-logs.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl border transition
                   {{ request()->routeIs('admin.audit-logs.*')
                        ? 'bg-indigo-600/20 text-white border-indigo-500/30 shadow-lg shadow-indigo-500/10'
                        : 'text-slate-300 border-transparent hover:bg-slate-800 hover:text-white' }}">
                    Audit Logs
                </a>

                <!-- Security Alerts -->
                <a href="{{ route('admin.security-alerts.index') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-xl border transition
                {{ request()->routeIs('admin.security-alerts.*')
                        ? 'bg-indigo-600/20 text-white border-indigo-500/30 shadow-lg shadow-indigo-500/10'
                        : 'text-slate-300 border-transparent hover:bg-slate-800 hover:text-white' }}">
                    Security Alerts
                </a>

                <!-- Users -->
                <a href="{{ route('admin.users.index') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-xl border transition
                {{ request()->routeIs('admin.users.*')
                        ? 'bg-indigo-600/20 text-white border-indigo-500/30 shadow-lg shadow-indigo-500/10'
                        : 'text-slate-300 border-transparent hover:bg-slate-800 hover:text-white' }}">
                    Users
                </a>

                <!-- Reports -->
                <a href="{{ route('admin.reports.index') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-xl border transition
                {{ request()->routeIs('admin.reports.*')
                        ? 'bg-indigo-600/20 text-white border-indigo-500/30 shadow-lg shadow-indigo-500/10'
                        : 'text-slate-300 border-transparent hover:bg-slate-800 hover:text-white' }}">
                    Reports
                </a>

                <!-- Settings -->
                <a href="{{ route('admin.settings.index') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-xl border transition
                {{ request()->routeIs('admin.settings.*')
                        ? 'bg-indigo-600/20 text-white border-indigo-500/30 shadow-lg shadow-indigo-500/10'
                        : 'text-slate-300 border-transparent hover:bg-slate-800 hover:text-white' }}">
                    Settings
                </a>

            </nav>

            <!-- Logout -->
            <div class="p-4 border-t border-slate-800">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-red-400 hover:bg-red-500/10 transition">
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">

            <!-- Top Bar -->
            <header class="bg-slate-950/95 backdrop-blur border-b border-slate-800 px-6 py-4">
                <div class="flex items-center justify-between">
                    <h1 class="text-xl font-semibold">@yield('title', 'Security Hub')</h1>

                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-indigo-500/20 border border-indigo-500/30 flex items-center justify-center text-indigo-300 font-semibold">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>

                        <div class="hidden sm:block">
                            <p class="text-sm font-medium">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-slate-400">Administrator</p>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 p-6">
                @yield('content')
            </main>

        </div>
    </div>

    @stack('scripts')
</body>
</html>