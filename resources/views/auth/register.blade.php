<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daftar Admin — {{ config('app.name', 'InvenLab') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <link href="https://fonts.googleapis.com/css2?family=Afacad+Flux:wght@500;600;700&family=Instrument+Sans:wght@400;500;600;700&family=Spline+Sans+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface text-on-surface font-body antialiased">
    <main class="min-h-screen flex flex-col items-center justify-center p-6">
        <div class="w-full max-w-md flex flex-col gap-8">
            <!-- Brand Header -->
            <div class="flex flex-col items-center gap-3 text-center">
                <a href="{{ url('/') }}" class="w-12 h-12 rounded-lg bg-primary text-on-primary flex items-center justify-center">
                    <span class="material-symbols-outlined text-headline-lg" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">science</span>
                </a>
                <div class="flex flex-col gap-1">
                    <span class="font-headline text-headline-lg text-primary tracking-tight">InvenLab</span>
                    <span class="font-body text-body-sm text-on-surface-variant">Sistem Manajemen &amp; Peminjaman Inventaris Lab Kampus</span>
                </div>
            </div>

            <!-- Register Card -->
            <article class="bg-surface-container border border-outline-variant rounded-lg p-8 flex flex-col gap-6">
                <header class="flex flex-col gap-1.5">
                    <h1 class="font-headline text-headline-md text-on-surface">Daftar Akun Admin</h1>
                    <p class="font-body text-body-md text-on-surface-variant text-pretty">Buat akun baru untuk mengelola inventaris, kategori, dan peminjaman alat laboratorium.</p>
                </header>

                <form method="POST" action="{{ route('register') }}" class="flex flex-col gap-5">
                    @csrf

                    <!-- Name -->
                    <label for="name" class="flex flex-col gap-2">
                        <span class="font-label text-label-md text-on-surface">Nama Lengkap</span>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined text-title-md text-on-surface-variant absolute left-3.5 pointer-events-none" aria-hidden="true">person</span>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Nama administrator" required autofocus autocomplete="name" class="w-full rounded bg-surface border border-outline pl-10 pr-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none transition-colors duration-state-change ease-state-change">
                        </div>
                        @error('name')
                            <span class="font-body text-body-sm text-error">{{ $message }}</span>
                        @enderror
                    </label>

                    <!-- Email Address -->
                    <label for="email" class="flex flex-col gap-2">
                        <span class="font-label text-label-md text-on-surface">Email Administrator</span>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined text-title-md text-on-surface-variant absolute left-3.5 pointer-events-none" aria-hidden="true">mail</span>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="admin@invenlab.ac.id" inputmode="email" required autocomplete="username" class="w-full rounded bg-surface border border-outline pl-10 pr-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none transition-colors duration-state-change ease-state-change">
                        </div>
                        @error('email')
                            <span class="font-body text-body-sm text-error">{{ $message }}</span>
                        @enderror
                    </label>

                    <!-- Password -->
                    <div class="flex flex-col gap-2">
                        <label for="password" class="font-label text-label-md text-on-surface">Kata Sandi</label>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined text-title-md text-on-surface-variant absolute left-3.5 pointer-events-none" aria-hidden="true">lock</span>
                            <input id="password" type="password" name="password" placeholder="Minimal 8 karakter" required autocomplete="new-password" class="w-full rounded bg-surface border border-outline pl-10 pr-10 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none transition-colors duration-state-change ease-state-change">
                            <button type="button" aria-label="Tampilkan kata sandi" onclick="const p=document.getElementById('password'); p.type = p.type === 'password' ? 'text' : 'password';" class="absolute right-3 text-on-surface-variant hover:text-on-surface transition-colors">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">visibility</span>
                            </button>
                        </div>
                        @error('password')
                            <span class="font-body text-body-sm text-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div class="flex flex-col gap-2">
                        <label for="password_confirmation" class="font-label text-label-md text-on-surface">Konfirmasi Kata Sandi</label>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined text-title-md text-on-surface-variant absolute left-3.5 pointer-events-none" aria-hidden="true">lock_reset</span>
                            <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Ulangi kata sandi" required autocomplete="new-password" class="w-full rounded bg-surface border border-outline pl-10 pr-10 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none transition-colors duration-state-change ease-state-change">
                            <button type="button" aria-label="Tampilkan konfirmasi kata sandi" onclick="const p=document.getElementById('password_confirmation'); p.type = p.type === 'password' ? 'text' : 'password';" class="absolute right-3 text-on-surface-variant hover:text-on-surface transition-colors">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">visibility</span>
                            </button>
                        </div>
                        @error('password_confirmation')
                            <span class="font-body text-body-sm text-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Primary Submit Button -->
                    <button type="submit" class="w-full inline-flex items-center justify-center gap-gutter-sm px-5 py-3 rounded bg-primary text-on-primary font-label text-label-lg hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 focus-visible:ring-offset-surface transition-opacity duration-state-change ease-state-change">
                        <span>Daftar Akun</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </button>
                </form>

                <div class="pt-4 border-t border-outline-variant text-center">
                    <span class="font-body text-body-sm text-on-surface-variant">Sudah memiliki akun?</span>
                    <a href="{{ route('login') }}" class="font-label text-label-md text-primary hover:underline ms-1">Masuk ke Panel Admin</a>
                </div>
            </article>

            <p class="font-body text-body-sm text-on-surface-variant text-center">
                &copy; {{ date('Y') }} InvenLab · Unit Pelaksana Teknis Laboratorium Terpadu
            </p>
        </div>
    </main>
</body>
</html>
