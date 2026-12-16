@extends('layouts.admin')

@section('title', 'Edit Barang')

@section('content')
    <div class="max-w-4xl w-full flex flex-col gap-6">
        <!-- Contextual Back Link -->
        <div>
            <a href="{{ route('items.index') }}" class="inline-flex items-center gap-2 font-label text-label-md text-on-surface-variant hover:text-primary transition-colors duration-state-change ease-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Data Inventaris</span>
            </a>
        </div>

        <!-- Page Header -->
        <header class="flex flex-col gap-1">
            <h1 class="font-headline text-headline-lg text-on-surface">Edit Data Barang</h1>
            <p class="font-body text-body-md text-on-surface-variant">Perbarui informasi detail inventaris laboratorium sebelum menyimpan perubahan ke basis data.</p>
        </header>

        <!-- Form Card -->
        <article class="bg-surface-container border border-outline-variant rounded-lg p-6 lg:p-8 flex flex-col gap-6">
            <form method="POST" action="{{ route('items.update', $item) }}" class="flex flex-col gap-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Kode Barang -->
                    <label for="item_code" class="flex flex-col gap-2">
                        <span class="font-label text-label-md text-on-surface">Kode Barang</span>
                        <input id="item_code" type="text" name="item_code" value="{{ old('item_code', $item->item_code) }}" placeholder="Contoh: ELK-004" required class="w-full rounded bg-surface border border-outline px-3.5 py-2.5 font-mono text-mono-md text-primary placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none transition-colors duration-state-change ease-state-change">
                        @error('item_code')
                            <span class="font-body text-body-sm text-error">{{ $message }}</span>
                        @enderror
                    </label>

                    <!-- Kategori -->
                    <label for="category_id" class="flex flex-col gap-2">
                        <span class="font-label text-label-md text-on-surface">Kategori Barang</span>
                        <select id="category_id" name="category_id" required class="w-full rounded bg-surface border border-outline px-3.5 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none transition-colors duration-state-change ease-state-change">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) old('category_id', $item->category_id) === (string) $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <span class="font-body text-body-sm text-error">{{ $message }}</span>
                        @enderror
                    </label>

                    <!-- Nama Barang -->
                    <label for="name" class="flex flex-col gap-2 md:col-span-2">
                        <span class="font-label text-label-md text-on-surface">Nama Barang</span>
                        <input id="name" type="text" name="name" value="{{ old('name', $item->name) }}" placeholder="Masukkan nama lengkap alat laboratorium" required class="w-full rounded bg-surface border border-outline px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none transition-colors duration-state-change ease-state-change">
                        @error('name')
                            <span class="font-body text-body-sm text-error">{{ $message }}</span>
                        @enderror
                    </label>

                    <!-- Stok -->
                    <label for="stock" class="flex flex-col gap-2">
                        <span class="font-label text-label-md text-on-surface">Jumlah Stok</span>
                        <input id="stock" type="number" name="stock" value="{{ old('stock', $item->stock) }}" min="0" inputmode="numeric" required class="w-full rounded bg-surface border border-outline px-3.5 py-2.5 font-body text-body-md text-on-surface tabular-nums focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none transition-colors duration-state-change ease-state-change">
                        @error('stock')
                            <span class="font-body text-body-sm text-error">{{ $message }}</span>
                        @enderror
                    </label>

                    <!-- Kondisi -->
                    <label for="condition" class="flex flex-col gap-2">
                        <span class="font-label text-label-md text-on-surface">Kondisi Barang</span>
                        <select id="condition" name="condition" required class="w-full rounded bg-surface border border-outline px-3.5 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none transition-colors duration-state-change ease-state-change">
                            <option value="baik" @selected(old('condition', $item->condition) === 'baik')>Baik</option>
                            <option value="rusak_ringan" @selected(old('condition', $item->condition) === 'rusak_ringan')>Rusak Ringan</option>
                            <option value="perbaikan" @selected(old('condition', $item->condition) === 'perbaikan')>Perbaikan</option>
                        </select>
                        @error('condition')
                            <span class="font-body text-body-sm text-error">{{ $message }}</span>
                        @enderror
                    </label>
                </div>

                <!-- Form Footer -->
                <footer class="flex items-center justify-end gap-3 pt-6 border-t border-outline-variant">
                    <a href="{{ route('items.index') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded bg-surface-container-high border border-outline text-on-surface font-label text-label-lg hover:bg-surface-container-highest transition-colors duration-state-change ease-state-change">
                        Batal
                    </a>
                    <button type="submit" class="inline-flex items-center justify-center gap-gutter-sm px-5 py-2.5 rounded bg-primary text-on-primary font-label text-label-lg hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary transition-opacity duration-state-change ease-state-change">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                        <span>Simpan Perubahan</span>
                    </button>
                </footer>
            </form>
        </article>
    </div>
@endsection
