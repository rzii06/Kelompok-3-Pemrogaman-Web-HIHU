@extends('layouts.admin')

@section('title', 'Kategori Barang')

@section('content')
    <!-- Header -->
    <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex flex-col gap-1">
            <h1 class="font-headline text-headline-lg text-on-surface">Kategori Barang</h1>
            <p class="font-body text-body-md text-on-surface-variant">Atur klasifikasi alat dan perangkat praktikum untuk memudahkan pencarian inventaris.</p>
        </div>

        <a href="{{ route('categories.create') }}" class="inline-flex items-center justify-center gap-gutter-sm px-4 py-2.5 rounded bg-primary text-on-primary font-label text-label-lg hover:opacity-90 transition-opacity duration-state-change ease-state-change self-start sm:self-auto">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
            <span>Tambah Kategori</span>
        </a>
    </header>

    <!-- Category Table -->
    <section aria-label="Tabel Kategori Barang">
        <div class="bg-surface-container border border-outline-variant rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-outline-variant bg-surface-container-low">
                            <th scope="col" class="px-6 py-3.5 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Kode</th>
                            <th scope="col" class="px-6 py-3.5 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Nama Kategori</th>
                            <th scope="col" class="px-6 py-3.5 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Deskripsi</th>
                            <th scope="col" class="px-6 py-3.5 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Jumlah Jenis</th>
                            <th scope="col" class="px-6 py-3.5 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Total Unit</th>
                            <th scope="col" class="px-6 py-3.5 font-label text-label-md text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($categories as $category)
                            <tr class="hover:bg-surface-container-high transition-colors duration-state-change ease-state-change">
                                <td class="px-6 py-4 font-mono text-mono-md text-primary tabular-nums">
                                    KAT-{{ str_pad((string) $category->id, 2, '0', STR_PAD_LEFT) }}
                                </td>
                                <td class="px-6 py-4 font-body text-body-md text-on-surface font-medium">
                                    {{ $category->name }}
                                </td>
                                <td class="px-6 py-4 font-body text-body-md text-on-surface-variant">
                                    {{ $category->description ?: '-' }}
                                </td>
                                <td class="px-6 py-4">
                                    <span role="status" class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-primary-container text-on-primary-container font-label text-label-md tabular-nums">
                                        {{ $category->items_count }} jenis
                                    </span>
                                </td>
                                <td class="px-6 py-4 font-body text-body-md text-on-surface tabular-nums">
                                    {{ (int) ($category->items_sum_stock ?? 0) }} unit
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('categories.edit', $category) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded bg-surface-container-high border border-outline-variant text-on-surface font-label text-label-md hover:border-primary hover:text-primary transition-colors duration-state-change ease-state-change">
                                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                                            <span>Edit</span>
                                        </a>
                                        <form method="POST" action="{{ route('categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori {{ addslashes($category->name) }}? Semua barang di dalam kategori ini juga akan terhapus.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded bg-error-container text-on-error-container font-label text-label-md hover:opacity-90 transition-opacity duration-state-change ease-state-change">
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
                                    Belum ada kategori barang yang terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $categories->links('partials.pagination') }}
        </div>
    </section>
@endsection
