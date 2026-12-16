@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
    <!-- Page Header -->
    <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex flex-col gap-1">
            <h1 class="font-headline text-headline-lg text-on-surface">Dashboard Admin</h1>
            <p class="font-body text-body-md text-on-surface-variant">Ringkasan ketersediaan stok peralatan dan aktivitas peminjaman laboratorium kampus.</p>
        </div>
        <a href="{{ route('items.create') }}" class="inline-flex items-center justify-center gap-gutter-sm px-4 py-2.5 rounded bg-primary text-on-primary font-label text-label-lg hover:opacity-90 transition-opacity duration-state-change ease-state-change self-start sm:self-auto">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
            <span>Tambah Barang</span>
        </a>
    </header>

    <!-- 4 Stat Cards -->
    <section aria-label="Statistik Inventaris" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 items-stretch">
        <!-- Card 1: Total Jenis Barang -->
        <article class="h-full bg-surface-container border border-outline-variant rounded-lg p-5 flex flex-col justify-between gap-4">
            <header class="flex items-center justify-between gap-2">
                <h2 class="font-label text-label-md text-on-surface-variant">Total Jenis Barang</h2>
                <span class="w-9 h-9 rounded bg-primary-container text-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">inventory_2</span>
                </span>
            </header>
            <div class="flex items-center justify-between gap-2">
                <p class="font-display text-display-lg text-on-surface tabular-nums">{{ number_format($totalItems, 0, ',', '.') }}</p>
                <span class="font-body text-body-sm text-primary">Jenis terdaftar</span>
            </div>
        </article>

        <!-- Card 2: Total Stok Tersedia -->
        <article class="h-full bg-surface-container border border-outline-variant rounded-lg p-5 flex flex-col justify-between gap-4">
            <header class="flex items-center justify-between gap-2">
                <h2 class="font-label text-label-md text-on-surface-variant">Total Stok Tersedia</h2>
                <span class="w-9 h-9 rounded bg-primary-container text-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">check_circle</span>
                </span>
            </header>
            <div class="flex items-center justify-between gap-2">
                <p class="font-display text-display-lg text-on-surface tabular-nums">{{ number_format($totalStock, 0, ',', '.') }}</p>
                <span class="font-body text-body-sm text-primary">Unit siap pakai</span>
            </div>
        </article>

        <!-- Card 3: Sedang Dipinjam -->
        <article class="h-full bg-surface-container border border-outline-variant rounded-lg p-5 flex flex-col justify-between gap-4">
            <header class="flex items-center justify-between gap-2">
                <h2 class="font-label text-label-md text-on-surface-variant">Sedang Dipinjam</h2>
                <span class="w-9 h-9 rounded bg-warning-container text-on-warning-container flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">pending_actions</span>
                </span>
            </header>
            <div class="flex items-center justify-between gap-2">
                <p class="font-display text-display-lg text-on-surface tabular-nums">{{ number_format($activeLoansCount, 0, ',', '.') }}</p>
                <span class="font-body text-body-sm text-on-surface-variant">Transaksi aktif</span>
            </div>
        </article>

        <!-- Card 4: Dikembalikan -->
        <article class="h-full bg-surface-container border border-outline-variant rounded-lg p-5 flex flex-col justify-between gap-4">
            <header class="flex items-center justify-between gap-2">
                <h2 class="font-label text-label-md text-on-surface-variant">Dikembalikan</h2>
                <span class="w-9 h-9 rounded bg-info-container text-on-info-container flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">assignment_turned_in</span>
                </span>
            </header>
            <div class="flex items-center justify-between gap-2">
                <p class="font-display text-display-lg text-on-surface tabular-nums">{{ number_format($returnedLoansCount, 0, ',', '.') }}</p>
                <span class="font-body text-body-sm text-on-surface-variant">Transaksi selesai</span>
            </div>
        </article>
    </section>

    <!-- Recent Borrowing History Table -->
    <section class="flex flex-col gap-4">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-title text-title-lg text-on-surface">Riwayat Peminjaman Terbaru</h2>
            <a href="{{ route('loans.index') }}" class="font-label text-label-md text-primary hover:underline inline-flex items-center gap-1">
                <span>Lihat Semua</span>
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_right</span>
            </a>
        </div>

        <div class="bg-surface-container border border-outline-variant rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-outline-variant bg-surface-container-low">
                            <th scope="col" class="px-6 py-3.5 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Kode Barang</th>
                            <th scope="col" class="px-6 py-3.5 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Peminjam</th>
                            <th scope="col" class="px-6 py-3.5 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Nama Barang</th>
                            <th scope="col" class="px-6 py-3.5 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Jumlah</th>
                            <th scope="col" class="px-6 py-3.5 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Tanggal Pinjam</th>
                            <th scope="col" class="px-6 py-3.5 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($recentLoans as $loan)
                            <tr class="hover:bg-surface-container-high transition-colors duration-state-change ease-state-change">
                                <td class="px-6 py-4 font-mono text-mono-md text-primary tabular-nums">
                                    {{ $loan->item?->item_code ?? '-' }}
                                </td>
                                <td class="px-6 py-4 font-body text-body-md text-on-surface">
                                    <div class="flex flex-col">
                                        <span class="font-medium">{{ $loan->borrower_name }}</span>
                                        <span class="font-body text-body-sm text-on-surface-variant">{{ $loan->borrower_nim }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 font-body text-body-md text-on-surface-variant">
                                    {{ $loan->item?->name ?? '-' }}
                                </td>
                                <td class="px-6 py-4 font-body text-body-md text-on-surface tabular-nums">
                                    {{ $loan->quantity }} unit
                                </td>
                                <td class="px-6 py-4 font-body text-body-md text-on-surface-variant tabular-nums">
                                    {{ $loan->loan_date?->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4">
                                    @if ($loan->status === 'dipinjam')
                                        <span role="status" class="inline-flex items-center px-3 py-1 rounded-full bg-warning-container text-on-warning-container font-label text-label-md">
                                            Dipinjam
                                        </span>
                                    @else
                                        <span role="status" class="inline-flex items-center px-3 py-1 rounded-full bg-success-container text-on-success-container font-label text-label-md">
                                            Dikembalikan
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center font-body text-body-md text-on-surface-variant">
                                    Belum ada riwayat transaksi peminjaman.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
