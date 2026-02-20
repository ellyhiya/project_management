<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>PM Studio | {{ $header ?? 'Workspace' }}</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] {
            display: none !important;
        }

        body {
            background-color: #f8fafc;
        }
    </style>
</head>

<body class="antialiased font-sans text-slate-900" x-data="{ sidebarOpen: true }">
    <div class="flex h-screen overflow-hidden">

        <aside
            class="bg-[#0f172a] text-white flex-shrink-0 transition-all duration-300 flex flex-col"
            :class="sidebarOpen ? 'w-64' : 'w-20'">

            <div class="h-20 flex items-center justify-between px-6 border-b border-slate-800">
                <span x-show="sidebarOpen" class="font-extrabold text-xl tracking-tight" x-cloak>PM Studio</span>
                <button @click="sidebarOpen = !sidebarOpen" class="text-slate-400 hover:text-white transition-colors focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>

            <nav class="flex-1 px-3 py-6 space-y-2 overflow-y-auto">
                <x-sidebar-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" icon="dashboard" sidebarOpen="sidebarOpen">Overview</x-sidebar-link>
                <x-sidebar-link :href="route('projects.index')" :active="request()->routeIs('projects.index')" icon="folder" sidebarOpen="sidebarOpen">Workspaces</x-sidebar-link>
                <x-sidebar-link :href="route('projects.archived')" :active="request()->routeIs('projects.archived')" icon="archive" sidebarOpen="sidebarOpen">Archive</x-sidebar-link>
                <x-sidebar-link :href="route('projects.calendar')" :active="request()->routeIs('projects.calendar')" icon="calendar" sidebarOpen="sidebarOpen">Calendar</x-sidebar-link>
                <x-sidebar-link :href="route('profile.edit')" :active="request()->routeIs('profile.edit')" icon="profile" sidebarOpen="sidebarOpen">Account</x-sidebar-link>
            </nav>

            <div class="p-4 border-t border-slate-800 bg-slate-900/50">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center w-full px-3 py-2 text-[10px] font-black uppercase text-red-500 hover:bg-red-500/10 rounded-lg transition-all group">
                        <svg class="w-5 h-5 mr-3 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                        <span x-show="sidebarOpen" x-cloak>Sign Out</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 flex flex-col overflow-hidden">

            <header class="h-20 bg-white border-b border-slate-200 flex items-center justify-between px-10 shrink-0">
                <h2 class="font-black text-xl text-slate-800 uppercase tracking-tight">{{ $header ?? 'Dashboard' }}</h2>

                <div class="flex items-center space-x-6">
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="relative text-slate-400 hover:text-indigo-600 transition-colors focus:outline-none">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                            </svg>
                            @php $unreadCount = Auth::user()->unreadNotifications->count(); @endphp
                            @if($unreadCount > 0)
                            <span class="absolute -top-1 -right-1 flex h-4 w-4 items-center justify-center rounded-full bg-red-500 text-[10px] font-black text-white ring-2 ring-white">
                                {{ $unreadCount }}
                            </span>
                            @endif
                        </button>

                        <div x-show="open" @click.away="open = false" x-cloak
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 translate-y-1"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            class="absolute right-0 mt-4 w-80 bg-white rounded-3xl shadow-2xl border border-slate-100 py-4 z-50">
                            <div class="px-6 py-2 flex justify-between items-center border-b border-slate-50 mb-2">
                                <h4 class="text-[10px] font-black uppercase text-slate-400 tracking-widest">Notifications</h4>
                                @if($unreadCount > 0)
                                <form action="{{ route('notifications.markRead') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="text-[9px] font-black text-indigo-500 uppercase hover:text-indigo-700">Clear All</button>
                                </form>
                                @endif
                            </div>
                            <div class="max-h-64 overflow-y-auto">
                                @forelse(Auth::user()->unreadNotifications as $notification)
                                <a href="{{ $notification->data['link'] ?? '#' }}" class="block px-6 py-4 hover:bg-slate-50 transition-colors">
                                    <p class="text-xs font-bold text-slate-800 leading-snug">{{ $notification->data['message'] }}</p>
                                    <span class="text-[9px] text-slate-400 font-black uppercase mt-1 block">{{ $notification->created_at->diffForHumans() }}</span>
                                </a>
                                @empty
                                <div class="px-6 py-10 text-center">
                                    <p class="text-xs font-bold text-slate-300">You are all caught up!</p>
                                </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center space-x-3 border-l border-slate-200 pl-6">
                        <div class="text-right hidden sm:block">
                            <p class="text-xs font-black text-slate-800 leading-none">{{ Auth::user()->name }}</p>
                            <p class="text-[9px] font-black text-indigo-500 uppercase tracking-tighter mt-1">{{ Auth::user()->is_admin ? 'Studio Director' : 'Contributor' }}</p>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-xs font-black text-slate-500 border border-slate-200 uppercase">
                            {{ substr(Auth::user()->name, 0, 2) }}
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-10">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>

</html>