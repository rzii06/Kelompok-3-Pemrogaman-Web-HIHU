@extends('layouts.admin')

@section('title', 'Peminjaman Barang')

@section('content')
    <!-- Header -->
    <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex flex-col gap-1">
            <h1 class="font-headline text-headline-lg text-on-surface">Peminjaman Barang</h1>
            <p class="font-body text-body-md text-on-surface-variant">Pantau seluruh transaksi peminjaman aktif dan konfirmasi pengembalian peralatan lab.</p>
        </div>

        <a href="{{ route('loans.create') }}" class="inline-flex items-center justify-center gap-gutter-sm px-4 py-2.5 rounded bg-primary text-on-primary font-label text-label-lg hover:opacity-90 transition-opacity duration-state-change ease-state-change self-start sm:self-auto">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
            <span>Catat Peminjaman</span>
        </a>
    </header>

    <!-- Transactions Table -->
    <section aria-label="Tabel Transaksi Peminjaman">
        <div class="bg-surface-container border border-outline-variant rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-outline-variant bg-surface-container-low">
                            <th scope="col" class="px-6 py-3.5 font-label text-label-md text-on-surface-variant uppercase tracking-wider">ID Transaksi</th>
                            <th scope="col" class="px-6 py-3.5 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Peminjam</th>
                            <th scope="col" class="px-6 py-3.5 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Nama Barang</th>
                            <th scope="col" class="px-6 py-3.5 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Jumlah</th>
                            <th scope="col" class="px-6 py-3.5 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Tgl Pinjam</th>
                            <th scope="col" class="px-6 py-3.5 font-label text-label-md text-on-surface-variant uppercase tracking-wider">Status</th>
                            <th scope="col" class="px-6 py-3.5 font-label text-label-md text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($loans as $loan)
                            <tr class="hover:bg-surface-container-high transition-colors duration-state-change ease-state-change">
                                <td class="px-6 py-4 font-mono text-mono-md text-primary tabular-nums whitespace-nowrap">
                                    TRX-{{ $loan->loan_date?->format('Y') ?? date('Y') }}-{{ str_pad((string) $loan->id, 3, '0', STR_PAD_LEFT) }}
                                </td>
                                <td class="px-6 py-4 font-body text-body-md text-on-surface">
                                    <div class="flex flex-col">
                                        <span class="font-medium">{{ $loan->borrower_name }}</span>
                                        <span class="font-body text-body-sm text-on-surface-variant">{{ $loan->borrower_nim }} · {{ $loan->borrower_phone }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 font-body text-body-md text-on-surface-variant">
                                    <div class="flex flex-col">
                                        <span class="text-on-surface">{{ $loan->item?->name ?? '-' }}</span>
                                        <span class="font-mono text-body-sm text-primary">{{ $loan->item?->item_code ?? '' }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 font-body text-body-md text-on-surface tabular-nums whitespace-nowrap">
                                    {{ $loan->quantity }} unit
                                </td>
                                <td class="px-6 py-4 font-body text-body-md text-on-surface-variant tabular-nums whitespace-nowrap">
                                    <div class="flex flex-col">
                                        <span>{{ $loan->loan_date?->format('d M Y') }}</span>
                                        @if ($loan->return_date)
                                            <span class="font-body text-body-sm text-on-success-container">Kembali: {{ $loan->return_date->format('d M Y') }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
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
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-2">
                                        @if ($loan->status === 'dipinjam')
                                            <form method="POST" action="{{ route('loans.return', $loan) }}" onsubmit="return confirm('Tandai barang telah dikembalikan? Stok akan ditambahkan kembali secara otomatis.');">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded bg-primary text-on-primary font-label text-label-md hover:opacity-90 transition-opacity duration-state-change ease-state-change">
                                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">assignment_return</span>
                                                    <span>Kembalikan</span>
                                                </button>
                                            </form>
                                        @endif

                                        <a href="{{ route('loans.edit', $loan) }}" aria-label="Edit peminjaman {{ $loan->borrower_name }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded bg-surface-container-high border border-outline-variant text-on-surface font-label text-label-md hover:border-primary hover:text-primary transition-colors duration-state-change ease-state-change">
                                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                                            <span>Edit</span>
                                        </a>

                                        <form method="POST" action="{{ route('loans.destroy', $loan) }}" onsubmit="return confirm('Hapus data peminjaman ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" aria-label="Hapus peminjaman {{ $loan->borrower_name }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded bg-error-container text-on-error-container font-label text-label-md hover:opacity-90 transition-opacity duration-state-change ease-state-change">
                                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>
                                                <span>Hapus</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-10 text-center font-body text-body-md text-on-surface-variant">
                                    Belum ada transaksi peminjaman barang.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $loans->links('partials.pagination') }}
        </div>
    </section>
@endsection
