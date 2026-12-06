@extends('layouts.admin')

@section('title', 'Users')

@section('content')
<div class="space-y-6">

    <!-- Page Header -->
    <div>
        <h1 class="text-4xl font-bold text-white">Users</h1>
        <p class="text-slate-400 mt-2">
            Manage user accounts and administrator access.
        </p>
    </div>

    <!-- Search -->
    <div class="bg-black border border-slate-800 rounded-3xl p-6">
        <form method="GET" action="{{ route('admin.users.index') }}">
            <div class="flex gap-3">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search by name or email..."
                    class="flex-1 rounded-xl bg-slate-950 border border-slate-800
                           text-white placeholder-slate-500
                           focus:ring-2 focus:ring-indigo-500
                           focus:border-indigo-500"
                >

                <button
                    type="submit"
                    class="px-5 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-500
                           text-white font-medium transition"
                >
                    Search
                </button>

                <a
                    href="{{ route('admin.users.index') }}"
                    class="px-5 py-3 rounded-xl bg-slate-800 hover:bg-slate-700
                           text-white font-medium transition"
                >
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Users Table -->
    <div class="bg-black border border-slate-800 rounded-3xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full table-fixed">
                <thead class="bg-slate-950 border-b border-slate-800">
                    <tr>
                        <th class="w-2/6 px-6 py-4 text-center text-xs font-semibold uppercase tracking-wider text-slate-400">
                            Name
                        </th>
                        <th class="w-2/6 px-6 py-4 text-center text-xs font-semibold uppercase tracking-wider text-slate-400">
                            Email
                        </th>
                        <th class="w-1/6 px-6 py-4 text-center text-xs font-semibold uppercase tracking-wider text-slate-400">
                            Role
                        </th>
                        <th class="w-1/6 px-6 py-4 text-center text-xs font-semibold uppercase tracking-wider text-slate-400">
                            Joined
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-800">
                    @forelse ($users as $user)
                        <tr class="hover:bg-slate-950/50 transition">
                            <!-- Name -->
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center text-center">
                                    <span class="text-white font-medium">
                                        {{ $user->name }}
                                    </span>
                                </div>
                            </td>

                            <!-- Email -->
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center text-center">
                                    <span class="text-slate-300 break-all">
                                        {{ $user->email }}
                                    </span>
                                </div>
                            </td>

                            <!-- Role -->
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center">
                                    <span class="inline-flex items-center justify-center
                                        px-4 py-2 rounded-xl text-xs font-semibold min-w-[90px]
                                        border
                                        {{ $user->role === 'admin'
                                            ? 'bg-indigo-500/10 text-indigo-400 border-indigo-500/20'
                                            : 'bg-slate-500/10 text-slate-300 border-slate-500/20' }}">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </div>
                            </td>

                            <!-- Joined -->
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center text-center">
                                    <span class="text-slate-400 whitespace-nowrap">
                                        {{ $user->created_at->format('M d, Y') }}
                                    </span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-slate-500">
                                No users found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if ($users->hasPages())
            <div class="px-6 py-4 border-t border-slate-800 bg-slate-950">
                {{ $users->links() }}
            </div>
        @endif
    </div>

</div>
@endsection