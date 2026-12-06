<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Security Hub - Security Monitoring Platform</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        body {
            background-color: #0B0F19;
        }
    </style>
</head>
<body class="text-gray-200 font-sans min-h-screen flex flex-col justify-between">

    <!-- Header -->
    <header class="border-b border-slate-800 bg-[#0B0F19]/80 backdrop-blur px-6 py-4">
        <div class="max-w-7xl mx-auto flex justify-between items-center">

            <!-- Logo -->
            <div class="flex items-center space-x-3">
                <svg class="w-10 h-10" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="5" y="5" width="90" height="90" rx="28" fill="#131826" stroke="#252f48" stroke-width="2"/>
                    <path d="M50 28C62 31 68 34 71 36V53C71 67.5 59.5 74.5 50 77C40.5 74.5 29 67.5 29 53V36C32 34 38 31 50 28Z"
                          stroke="#818cf8" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round" fill="#1a1f33"/>
                </svg>

                <div>
                    <span class="text-lg font-bold tracking-wider uppercase text-white">Security Hub</span>
                    <span class="block text-xs text-indigo-400 font-semibold -mt-1">
                        Security Monitoring Platform
                    </span>
                </div>
            </div>

            <!-- Login Button -->
            <a href="/login"
               class="px-4 py-2 text-sm font-medium text-slate-300 hover:text-white border border-slate-800 hover:border-slate-600 rounded-xl transition">
                Sign In
            </a>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-4xl mx-auto px-6 py-16 text-center my-auto">

        <!-- Badge -->
        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 mb-6">
            <span class="w-2 h-2 rounded-full bg-indigo-500 mr-2 animate-pulse"></span>
            Real-Time Audit Logging, Security Alerts, and Analytics
        </span>

        <!-- Hero Heading -->
        <h1 class="text-4xl md:text-5xl font-extrabold text-white tracking-tight mb-4">
            Centralized Security Monitoring <br>
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-blue-400">
                & Audit Management Platform
            </span>
        </h1>

        <!-- Hero Description -->
        <p class="text-lg text-slate-400 max-w-2xl mx-auto mb-8 leading-relaxed">
            Monitor user activities, detect suspicious login attempts, and analyze security events
            through a centralized dashboard designed for administrators and system managers.
        </p>

        <!-- Buttons -->
        <div class="flex flex-col sm:flex-row justify-center items-center gap-4 mb-16">
            <a href="/login"
               class="w-full sm:w-auto px-8 py-3 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold rounded-2xl shadow-lg shadow-indigo-600/20 transition text-center">
                Get Started
            </a>

            <a href="/login"
               class="w-full sm:w-auto px-8 py-3 bg-slate-900/80 hover:bg-slate-900 text-slate-300 font-semibold rounded-2xl border border-slate-800 transition text-center">
                View Dashboard
            </a>
        </div>

        <!-- Feature Cards -->
        <div class="grid md:grid-cols-3 gap-6 text-left">

            <!-- Feature 1 -->
            <div class="p-6 bg-black/40 rounded-3xl border border-slate-800/80">
                <div class="text-indigo-400 mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <h3 class="text-base font-semibold text-white mb-1">
                    Role-Based Access Control
                </h3>
                <p class="text-sm text-slate-400">
                    Secure authentication and permission-based access for administrators and authorized users.
                </p>
            </div>

            <!-- Feature 2 -->
            <div class="p-6 bg-black/40 rounded-3xl border border-slate-800/80">
                <div class="text-indigo-400 mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-base font-semibold text-white mb-1">
                    Automated Audit Logs
                </h3>
                <p class="text-sm text-slate-400">
                    Automatically record logins, updates, and important system activities in a centralized audit trail.
                </p>
            </div>

            <!-- Feature 3 -->
            <div class="p-6 bg-black/40 rounded-3xl border border-slate-800/80">
                <div class="text-indigo-400 mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <h3 class="text-base font-semibold text-white mb-1">
                    Security Alerts
                </h3>
                <p class="text-sm text-slate-400">
                    Detect suspicious login attempts and high-risk events with real-time severity monitoring.
                </p>
            </div>

        </div>
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-900 bg-[#060911] px-6 py-4 text-center text-xs text-slate-500">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row justify-between items-center gap-2">
            <p>&copy; 2026 Security Hub. All rights reserved.</p>
            <p class="text-slate-400 font-medium">Built with Laravel & Tailwind CSS</p>
        </div>
    </footer>

</body>
</html>