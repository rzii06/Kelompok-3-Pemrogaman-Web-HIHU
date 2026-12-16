@extends('layouts.admin')

@section('title', 'Edit Kategori')

@section('content')
    <div class="max-w-3xl w-full flex flex-col gap-6">
        <!-- Contextual Back Link -->
        <div>
            <a href="{{ route('categories.index') }}" class="inline-flex items-center gap-2 font-label text-label-md text-on-surface-variant hover:text-primary transition-colors duration-state-change ease-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Kategori Barang</span>
            </a>
        </div>

        <!-- Page Header -->
        <header class="flex flex-col gap-1">
            <h1 class="font-headline text-headline-lg text-on-surface">Edit Kategori Barang</h1>
            <p class="font-body text-body-md text-on-surface-variant">Perbarui nama atau deskripsi kategori inventaris sebelum menyimpan perubahan.</p>
        </header>

        <!-- Form Card -->
        <article class="bg-surface-container border border-outline-variant rounded-lg p-6 lg:p-8 flex flex-col gap-6">
            <form method="POST" action="{{ route('categories.update', $category) }}" class="flex flex-col gap-6">
                @csrf
                @method('PUT')

                <div class="flex flex-col gap-6">
                    <!-- Nama Kategori -->
                    <label for="name" class="flex flex-col gap-2">
                        <span class="font-label text-label-md text-on-surface">Nama Kategori</span>
                        <input id="name" type="text" name="name" value="{{ old('name', $category->name) }}" placeholder="Contoh: Elektronik" required autofocus class="w-full rounded bg-surface border border-outline px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none transition-colors duration-state-change ease-state-change">
                        @error('name')
                            <span class="font-body text-body-sm text-error">{{ $message }}</span>
                        @enderror
                    </label>

                    <!-- Deskripsi -->
                    <label for="description" class="flex flex-col gap-2">
                        <span class="font-label text-label-md text-on-surface">Deskripsi</span>
                        <textarea id="description" name="description" rows="4" placeholder="Tambahkan keterangan singkat cakupan kategori ini..." class="w-full rounded bg-surface border border-outline px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none transition-colors duration-state-change ease-state-change">{{ old('description', $category->description) }}</textarea>
                        @error('description')
                            <span class="font-body text-body-sm text-error">{{ $message }}</span>
                        @enderror
                    </label>
                </div>

                <!-- Form Footer -->
                <footer class="flex items-center justify-end gap-3 pt-6 border-t border-outline-variant">
                    <a href="{{ route('categories.index') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded bg-surface-container-high border border-outline text-on-surface font-label text-label-lg hover:bg-surface-container-highest transition-colors duration-state-change ease-state-change">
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
