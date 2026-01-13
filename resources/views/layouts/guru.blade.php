<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Guru LMS' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-900">
    <div class="min-h-screen bg-[radial-gradient(circle_at_top,_rgba(99,102,241,0.12),_transparent_45%)]">
        <div class="flex">
            <aside class="sticky top-0 h-screen w-72 bg-gradient-to-b from-indigo-700 to-indigo-900 px-6 py-8 text-white">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/15">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-[0.2em] text-white/70">Dashboard</p>
                        <p class="font-display text-lg font-semibold">LMS Guru</p>
                    </div>
                </div>

                <nav class="mt-8 space-y-2 text-sm">
                    <a href="{{ route('guru.dashboard') }}" class="flex items-center gap-3 rounded-xl px-4 py-2 hover:bg-white/10">
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('guru.courses.index') }}" class="flex items-center gap-3 rounded-xl px-4 py-2 hover:bg-white/10">
                        <span>Course Saya</span>
                    </a>
                    <a href="{{ route('guru.grades.index') }}" class="flex items-center gap-3 rounded-xl px-4 py-2 hover:bg-white/10">
                        <span>Nilai</span>
                    </a>
                </nav>
            </aside>

            <div class="flex-1 px-8 py-6">
                <header class="flex flex-wrap items-center justify-between gap-4">
                    <div class="relative w-full max-w-md">
                        <input type="text" placeholder="Cari course, modul, quiz..."
                            class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                    </div>
                    <div class="flex items-center gap-3">
                        <button class="flex h-10 w-10 items-center justify-center rounded-2xl border border-slate-200 bg-white shadow-sm">
                            <svg class="h-5 w-5 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.5-1.5A2 2 0 0 1 18 14.5V11a6 6 0 0 0-12 0v3.5a2 2 0 0 1-.5 1.3L4 17h5" />
                            </svg>
                        </button>
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open" class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-white px-3 py-2 shadow-sm">
                                <div class="flex h-8 w-8 items-center justify-center rounded-xl bg-indigo-100 text-indigo-600 font-semibold">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                                <div class="text-left text-sm">
                                    <p class="font-semibold">{{ auth()->user()->name }}</p>
                                    <p class="text-xs text-slate-500">Guru</p>
                                </div>
                                <svg class="h-4 w-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="open" @click.outside="open = false"
                                class="absolute right-0 z-10 mt-2 w-40 rounded-xl border border-slate-100 bg-white py-2 text-sm shadow-lg">
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 hover:bg-slate-50">Profil</a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full px-4 py-2 text-left hover:bg-slate-50">Logout</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </header>

                <main class="mt-6">
                    <x-flash />
                    @yield('content')
                </main>
            </div>
        </div>
    </div>
</body>
</html>
