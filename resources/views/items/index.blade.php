@extends('layouts.admin')

@section('title', 'Data Inventaris')

@section('content')
    <!-- Header -->
    <header class="flex flex-col gap-1">
        <h1 class="font-headline text-headline-lg text-on-surface">Data Inventaris</h1>
        <p class="font-body text-body-md text-on-surface-variant">Kelola daftar peralatan laboratorium, ketersediaan stok, dan status kondisi barang.</p>
    </header>

    <!-- Top Search Bar & Primary Action -->
    <section aria-label="Pencarian dan Tambah Barang" class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <form method="GET" action="{{ route('items.index') }}" class="flex items-center gap-2 flex-1 max-w-lg">
            <div class="relative flex-1 flex items-center">
                <span class="material-symbols-outlined text-title-md text-on-surface-variant absolute left-3.5 pointer-events-none" aria-hidden="true">search</span>
                <input type="search" name="search" value="{{ $search }}" aria-label="Cari barang inventaris" placeholder="Cari kode barang atau nama barang..." class="w-full rounded bg-surface-container border border-outline pl-10 pr-4 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none transition-colors duration-state-change ease-state-change">
            </div>
            <button type="submit" class="inline-flex items-center justify-center px-4 py-2.5 rounded bg-surface-container-high border border-outline text-on-surface font-label text-label-md hover:border-primary hover:text-primary transition-colors duration-state-change ease-state-change">
                Cari
            </button>
            @if ($search !== '')
                <a href="{{ route('items.index') }}" class="inline-flex items-center justify-center px-3 py-2.5 rounded text-on-surface-variant hover:text-on-surface font-label text-label-md transition-colors duration-state-change ease-state-change">
                    Reset
                </a>
            @endif
        </form>

        <a href="{{ route('items.create') }}" class="inline-flex items-center justify-center gap-gutter-sm px-4 py-2.5 rounded bg-primary text-on-primary font-label text-label-lg hover:opacity-90 transition-opacity duration-state-change ease-state-change self-start sm:self-auto">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
            <span>Tambah Barang</span>
        </a>
    </section>

    <!-- Inventory Table -->
    <section aria-label="Tabel Data Inventaris">
        <div class="bg-surface-container border border-outline-variant rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-outline-variant bg-surface-container-low">
                            <th scope="col" class="px-6 py-3.5 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Kode Barang</th>
                            <th scope="col" class="px-6 py-3.5 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Nama Barang</th>
                            <th scope="col" class="px-6 py-3.5 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Kategori</th>
                            <th scope="col" class="px-6 py-3.5 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Stok</th>
                            <th scope="col" class="px-6 py-3.5 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Kondisi</th>
                            <th scope="col" class="px-6 py-3.5 font-label text-label-md text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($items as $item)
                            <tr class="hover:bg-surface-container-high transition-colors duration-state-change ease-state-change">
                                <td class="px-6 py-4 font-mono text-mono-md text-primary tabular-nums">
                                    {{ $item->item_code }}
                                </td>
                                <td class="px-6 py-4 font-body text-body-md text-on-surface font-medium">
                                    {{ $item->name }}
                                </td>
                                <td class="px-6 py-4 font-body text-body-md text-on-surface-variant">
                                    {{ $item->category?->name ?? '-' }}
                                </td>
                                <td class="px-6 py-4 font-body text-body-md text-on-surface tabular-nums">
                                    {{ $item->stock }} unit
                                </td>
                                <td class="px-6 py-4">
                                    @if ($item->condition === 'baik')
                                        <span role="status" class="inline-flex items-center px-3 py-1 rounded-full bg-success-container text-on-success-container font-label text-label-md">
                                            Baik
                                        </span>
                                    @elseif ($item->condition === 'rusak_ringan')
                                        <span role="status" class="inline-flex items-center px-3 py-1 rounded-full bg-warning-container text-on-warning-container font-label text-label-md">
                                            Rusak Ringan
                                        </span>
                                    @else
                                        <span role="status" class="inline-flex items-center px-3 py-1 rounded-full bg-error-container text-on-error-container font-label text-label-md">
                                            Perbaikan
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('items.edit', $item) }}" aria-label="Edit {{ $item->name }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded bg-surface-container-high border border-outline-variant text-on-surface font-label text-label-md hover:border-primary hover:text-primary transition-colors duration-state-change ease-state-change">
                                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                                            <span>Edit</span>
                                        </a>
                                        <form method="POST" action="{{ route('items.destroy', $item) }}" onsubmit="return confirm('Hapus barang {{ addslashes($item->name) }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" aria-label="Hapus {{ $item->name }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded bg-error-container text-on-error-container font-label text-label-md hover:opacity-90 transition-opacity duration-state-change ease-state-change">
                                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>
                                                <span>Hapus</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center font-body text-body-md text-on-surface-variant">
                                    @if ($search !== '')
                                        Tidak ditemukan barang yang cocok dengan pencarian "{{ $search }}".
                                    @else
                                        Belum ada data barang inventaris.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $items->links('partials.pagination') }}
        </div>
    </section>
@endsection
