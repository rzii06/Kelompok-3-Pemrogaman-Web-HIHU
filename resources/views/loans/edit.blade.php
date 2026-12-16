@extends('layouts.admin')

@section('title', 'Edit Peminjaman')

@section('content')
    <div class="max-w-4xl w-full flex flex-col gap-6">
        <!-- Contextual Back Link -->
        <div>
            <a href="{{ route('loans.index') }}" class="inline-flex items-center gap-2 font-label text-label-md text-on-surface-variant hover:text-primary transition-colors duration-state-change ease-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Peminjaman Barang</span>
            </a>
        </div>

        <!-- Page Header -->
        <header class="flex flex-col gap-1">
            <h1 class="font-headline text-headline-lg text-on-surface">Edit Transaksi Peminjaman</h1>
            <p class="font-body text-body-md text-on-surface-variant">Perbarui detail peminjaman. Perubahan jumlah, barang, atau status akan menyesuaikan stok secara otomatis.</p>
        </header>

        <!-- Form Card -->
        <article class="bg-surface-container border border-outline-variant rounded-lg p-6 lg:p-8 flex flex-col gap-6">
            <form method="POST" action="{{ route('loans.update', $loan) }}" class="flex flex-col gap-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Barang Inventaris -->
                    <label for="item_id" class="flex flex-col gap-2 md:col-span-2">
                        <span class="font-label text-label-md text-on-surface">Barang Inventaris</span>
                        <select id="item_id" name="item_id" required class="w-full rounded bg-surface border border-outline px-3.5 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none transition-colors duration-state-change ease-state-change">
                            <option value="">-- Pilih Barang --</option>
                            @foreach ($items as $item)
                                <option value="{{ $item->id }}" @selected((string) old('item_id', $loan->item_id) === (string) $item->id)>
                                    {{ $item->item_code }} — {{ $item->name }} (Stok: {{ $item->stock }})
                                </option>
                            @endforeach
                        </select>
                        @error('item_id')
                            <span class="font-body text-body-sm text-error">{{ $message }}</span>
                        @enderror
                    </label>

                    <!-- Nama Peminjam -->
                    <label for="borrower_name" class="flex flex-col gap-2">
                        <span class="font-label text-label-md text-on-surface">Nama Peminjam</span>
                        <input id="borrower_name" type="text" name="borrower_name" value="{{ old('borrower_name', $loan->borrower_name) }}" required class="w-full rounded bg-surface border border-outline px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none transition-colors duration-state-change ease-state-change">
                        @error('borrower_name')
                            <span class="font-body text-body-sm text-error">{{ $message }}</span>
                        @enderror
                    </label>

                    <!-- NIM Peminjam -->
                    <label for="borrower_nim" class="flex flex-col gap-2">
                        <span class="font-label text-label-md text-on-surface">NIM Peminjam</span>
                        <input id="borrower_nim" type="text" name="borrower_nim" value="{{ old('borrower_nim', $loan->borrower_nim) }}" required class="w-full rounded bg-surface border border-outline px-3.5 py-2.5 font-mono text-mono-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none transition-colors duration-state-change ease-state-change">
                        @error('borrower_nim')
                            <span class="font-body text-body-sm text-error">{{ $message }}</span>
                        @enderror
                    </label>

                    <!-- No. HP Peminjam -->
                    <label for="borrower_phone" class="flex flex-col gap-2">
                        <span class="font-label text-label-md text-on-surface">Nomor Telepon / WhatsApp</span>
                        <input id="borrower_phone" type="text" name="borrower_phone" value="{{ old('borrower_phone', $loan->borrower_phone) }}" required class="w-full rounded bg-surface border border-outline px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none transition-colors duration-state-change ease-state-change">
                        @error('borrower_phone')
                            <span class="font-body text-body-sm text-error">{{ $message }}</span>
                        @enderror
                    </label>

                    <!-- Jumlah Pinjam -->
                    <label for="quantity" class="flex flex-col gap-2">
                        <span class="font-label text-label-md text-on-surface">Jumlah Pinjam</span>
                        <input id="quantity" type="number" name="quantity" value="{{ old('quantity', $loan->quantity) }}" min="1" inputmode="numeric" required class="w-full rounded bg-surface border border-outline px-3.5 py-2.5 font-body text-body-md text-on-surface tabular-nums focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none transition-colors duration-state-change ease-state-change">
                        @error('quantity')
                            <span class="font-body text-body-sm text-error">{{ $message }}</span>
                        @enderror
                    </label>

                    <!-- Tanggal Pinjam -->
                    <label for="loan_date" class="flex flex-col gap-2">
                        <span class="font-label text-label-md text-on-surface">Tanggal Pinjam</span>
                        <input id="loan_date" type="date" name="loan_date" value="{{ old('loan_date', $loan->loan_date?->toDateString()) }}" required class="w-full rounded bg-surface border border-outline px-3.5 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none transition-colors duration-state-change ease-state-change">
                        @error('loan_date')
                            <span class="font-body text-body-sm text-error">{{ $message }}</span>
                        @enderror
                    </label>

                    <!-- Status -->
                    <label for="status" class="flex flex-col gap-2">
                        <span class="font-label text-label-md text-on-surface">Status Peminjaman</span>
                        <select id="status" name="status" class="w-full rounded bg-surface border border-outline px-3.5 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none transition-colors duration-state-change ease-state-change">
                            <option value="dipinjam" @selected(old('status', $loan->status) === 'dipinjam')>Dipinjam</option>
                            <option value="dikembalikan" @selected(old('status', $loan->status) === 'dikembalikan')>Dikembalikan</option>
                        </select>
                        @error('status')
                            <span class="font-body text-body-sm text-error">{{ $message }}</span>
                        @enderror
                    </label>

                    <!-- Tanggal Kembali -->
                    <label for="return_date" class="flex flex-col gap-2 md:col-span-2">
                        <span class="font-label text-label-md text-on-surface">Tanggal Pengembalian (Opsional)</span>
                        <input id="return_date" type="date" name="return_date" value="{{ old('return_date', $loan->return_date?->toDateString()) }}" class="w-full rounded bg-surface border border-outline px-3.5 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none transition-colors duration-state-change ease-state-change">
                        @error('return_date')
                            <span class="font-body text-body-sm text-error">{{ $message }}</span>
                        @enderror
                    </label>
                </div>

                <!-- Form Footer -->
                <footer class="flex items-center justify-end gap-3 pt-6 border-t border-outline-variant">
                    <a href="{{ route('loans.index') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded bg-surface-container-high border border-outline text-on-surface font-label text-label-lg hover:bg-surface-container-highest transition-colors duration-state-change ease-state-change">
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
