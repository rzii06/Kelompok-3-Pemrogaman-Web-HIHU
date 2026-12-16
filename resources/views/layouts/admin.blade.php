<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Admin') — {{ config('app.name', 'InvenLab') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <link href="https://fonts.googleapis.com/css2?family=Afacad+Flux:wght@500;600;700&family=Instrument+Sans:wght@400;500;600;700&family=Spline+Sans+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface text-on-surface font-body antialiased">
    @php
        $user = Auth::user();
        $initials = collect(explode(' ', trim($user?->name ?? 'AD')))
            ->filter()
            ->take(2)
            ->map(fn (string $part): string => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('');
    @endphp

    <div class="min-h-screen flex flex-col lg:flex-row">
        <!-- Sidebar Desktop / Top Header Mobile -->
        <aside class="w-full lg:w-64 shrink-0 bg-surface-container border-b lg:border-b-0 lg:border-r border-outline-variant lg:min-h-screen flex flex-col justify-between p-6 gap-6">
            <div class="flex flex-col gap-6 lg:gap-8">
                <!-- Header Brand & Mobile Logout -->
                <div class="flex items-center justify-between gap-3">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded bg-primary text-on-primary flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-title-lg" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">science</span>
                        </div>
                        <div class="flex flex-col">
                            <span class="font-headline text-headline-md text-primary leading-none">InvenLab</span>
                            <span class="font-body text-body-sm text-on-surface-variant">Inventaris Lab Kampus</span>
                        </div>
                    </a>

                    <form method="POST" action="{{ route('logout') }}" class="lg:hidden">
                        @csrf
                        <button type="submit" aria-label="Keluar" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded text-on-surface-variant hover:text-error hover:bg-error-container/30 font-label text-label-md transition-colors duration-state-change ease-state-change">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>

                <!-- Navigation Menu -->
                <nav aria-label="Menu Utama" class="flex flex-row lg:flex-col gap-1.5 overflow-x-auto">
                    <a href="{{ route('dashboard') }}"
                       @if (request()->routeIs('dashboard')) aria-current="page" @endif
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded font-label text-label-lg whitespace-nowrap transition-colors duration-state-change ease-state-change {{ request()->routeIs('dashboard') ? 'bg-primary-container text-primary' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high' }}">
                        <span class="material-symbols-outlined text-title-md" @if (request()->routeIs('dashboard')) style="font-variation-settings: 'FILL' 1;" @endif aria-hidden="true">dashboard</span>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('items.index') }}"
                       @if (request()->routeIs('items.*')) aria-current="page" @endif
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded font-label text-label-lg whitespace-nowrap transition-colors duration-state-change ease-state-change {{ request()->routeIs('items.*') ? 'bg-primary-container text-primary' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high' }}">
                        <span class="material-symbols-outlined text-title-md" @if (request()->routeIs('items.*')) style="font-variation-settings: 'FILL' 1;" @endif aria-hidden="true">inventory_2</span>
                        <span>Data Inventaris</span>
                    </a>

                    <a href="{{ route('categories.index') }}"
                       @if (request()->routeIs('categories.*')) aria-current="page" @endif
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded font-label text-label-lg whitespace-nowrap transition-colors duration-state-change ease-state-change {{ request()->routeIs('categories.*') ? 'bg-primary-container text-primary' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high' }}">
                        <span class="material-symbols-outlined text-title-md" @if (request()->routeIs('categories.*')) style="font-variation-settings: 'FILL' 1;" @endif aria-hidden="true">category</span>
                        <span>Kategori Barang</span>
                    </a>

                    <a href="{{ route('loans.index') }}"
                       @if (request()->routeIs('loans.*')) aria-current="page" @endif
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded font-label text-label-lg whitespace-nowrap transition-colors duration-state-change ease-state-change {{ request()->routeIs('loans.*') ? 'bg-primary-container text-primary' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high' }}">
                        <span class="material-symbols-outlined text-title-md" @if (request()->routeIs('loans.*')) style="font-variation-settings: 'FILL' 1;" @endif aria-hidden="true">swap_horiz</span>
                        <span>Peminjaman Barang</span>
                    </a>
                </nav>
            </div>

            <!-- Admin Profile & Logout -->
            <div class="hidden lg:flex flex-col gap-4 pt-6 border-t border-outline-variant">
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded p-1 -m-1 hover:bg-surface-container-high transition-colors duration-state-change ease-state-change">
                    <div class="w-9 h-9 rounded-full bg-surface-container-high border border-outline flex items-center justify-center text-primary font-label text-label-md shrink-0">
                        <span>{{ $initials }}</span>
                    </div>
                    <div class="flex flex-col min-w-0">
                        <span class="font-label text-label-md text-on-surface truncate">{{ $user?->name }}</span>
                        <span class="font-body text-body-sm text-on-surface-variant truncate">{{ $user?->email }}</span>
                    </div>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-2.5 px-3 py-2 rounded text-on-surface-variant hover:text-error hover:bg-error-container/30 font-label text-label-md transition-colors duration-state-change ease-state-change">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 min-w-0 p-6 lg:p-page-margin max-w-7xl w-full mx-auto flex flex-col gap-8">
            @if (session('success'))
                <div role="status" class="flex items-center gap-3 rounded-lg bg-success-container border border-success/40 px-4 py-3 text-on-success-container font-body text-body-md">
                    <span class="material-symbols-outlined text-title-md text-success shrink-0" aria-hidden="true">check_circle</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div role="alert" class="flex items-center gap-3 rounded-lg bg-error-container border border-error/40 px-4 py-3 text-on-error-container font-body text-body-md">
                    <span class="material-symbols-outlined text-title-md text-error shrink-0" aria-hidden="true">error</span>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
