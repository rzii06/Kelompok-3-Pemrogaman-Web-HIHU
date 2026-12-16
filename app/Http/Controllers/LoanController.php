<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLoanRequest;
use App\Http\Requests\UpdateLoanRequest;
use App\Models\Item;
use App\Models\Loan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LoanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $loans = Loan::with(['item.category', 'user'])
            ->latest('loan_date')
            ->latest('id')
            ->paginate(10);

        return view('loans.index', compact('loans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $items = Item::with('category')
            ->orderBy('name')
            ->get();

        return view('loans.create', compact('items'));
    }

    /**
     * Store a newly created loan and decrement item stock atomically.
     */
    public function store(StoreLoanRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        return DB::transaction(function () use ($request, $validated): RedirectResponse {
            $item = Item::lockForUpdate()->findOrFail($validated['item_id']);

            if ($validated['quantity'] > $item->stock) {
                $message = "Stok barang \"{$item->name}\" tidak mencukupi. Stok tersedia: {$item->stock}.";

                return back()
                    ->withInput()
                    ->withErrors(['quantity' => $message])
                    ->with('error', $message);
            }

            Loan::create([
                'user_id' => $request->user()->id,
                'item_id' => $item->id,
                'borrower_name' => $validated['borrower_name'],
                'borrower_nim' => $validated['borrower_nim'],
                'borrower_phone' => $validated['borrower_phone'],
                'quantity' => $validated['quantity'],
                'loan_date' => $validated['loan_date'],
                'return_date' => null,
                'status' => 'dipinjam',
            ]);

            $item->decrement('stock', $validated['quantity']);

            return redirect()
                ->route('loans.index')
                ->with('success', 'Peminjaman berhasil dicatat dan stok barang telah dikurangi.');
        });
    }

    /**
     * Display the specified resource.
     */
    public function show(Loan $loan): View
    {
        $loan->load(['item.category', 'user']);

        return view('loans.show', compact('loan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Loan $loan): View
    {
        $items = Item::with('category')
            ->orderBy('name')
            ->get();

        return view('loans.edit', compact('loan', 'items'));
    }

    /**
     * Update the specified loan and synchronize item stock changes.
     */
    public function update(UpdateLoanRequest $request, Loan $loan): RedirectResponse
    {
        $validated = $request->validated();

        return DB::transaction(function () use ($loan, $validated): RedirectResponse {
            $lockedLoan = Loan::lockForUpdate()->findOrFail($loan->id);
            $newStatus = $validated['status'] ?? $lockedLoan->status;
            $newItemId = (int) $validated['item_id'];
            $newQuantity = (int) $validated['quantity'];

            // Lock items in deterministic order to avoid deadlocks when item changes.
            if ($lockedLoan->item_id === $newItemId) {
                $oldItem = Item::lockForUpdate()->findOrFail($lockedLoan->item_id);
                $newItem = $oldItem;
            } else {
                $firstId = min($lockedLoan->item_id, $newItemId);
                $secondId = max($lockedLoan->item_id, $newItemId);
                $firstItem = Item::lockForUpdate()->findOrFail($firstId);
                $secondItem = Item::lockForUpdate()->findOrFail($secondId);

                $oldItem = $lockedLoan->item_id === $firstId ? $firstItem : $secondItem;
                $newItem = $newItemId === $firstId ? $firstItem : $secondItem;
            }

            $availableStock = $newItem->stock + (($lockedLoan->status === 'dipinjam' && $lockedLoan->item_id === $newItem->id) ? $lockedLoan->quantity : 0);

            if ($newStatus === 'dipinjam' && $newQuantity > $availableStock) {
                $message = "Stok barang \"{$newItem->name}\" tidak mencukupi. Stok tersedia: {$availableStock}.";

                return back()
                    ->withInput()
                    ->withErrors(['quantity' => $message])
                    ->with('error', $message);
            }

            if ($lockedLoan->status === 'dipinjam') {
                $oldItem->increment('stock', $lockedLoan->quantity);
            }

            if ($newStatus === 'dipinjam') {
                $newItem->decrement('stock', $newQuantity);
            }

            $returnDate = $newStatus === 'dikembalikan'
                ? ($validated['return_date'] ?? $lockedLoan->return_date ?? now())
                : null;

            $lockedLoan->update([
                'item_id' => $newItem->id,
                'borrower_name' => $validated['borrower_name'],
                'borrower_nim' => $validated['borrower_nim'],
                'borrower_phone' => $validated['borrower_phone'],
                'quantity' => $newQuantity,
                'loan_date' => $validated['loan_date'],
                'return_date' => $returnDate,
                'status' => $newStatus,
            ]);

            return redirect()
                ->route('loans.index')
                ->with('success', 'Data peminjaman berhasil diperbarui.');
        });
    }

    /**
     * Remove the specified loan and restore stock if still borrowed.
     */
    public function destroy(Loan $loan): RedirectResponse
    {
        DB::transaction(function () use ($loan): void {
            $lockedLoan = Loan::lockForUpdate()->findOrFail($loan->id);

            if ($lockedLoan->status === 'dipinjam') {
                $item = Item::lockForUpdate()->find($lockedLoan->item_id);
                if ($item !== null) {
                    $item->increment('stock', $lockedLoan->quantity);
                }
            }

            $lockedLoan->delete();
        });

        return redirect()
            ->route('loans.index')
            ->with('success', 'Data peminjaman berhasil dihapus.');
    }

    /**
     * Mark a borrowed item as returned and restore its stock.
     */
    public function returnItem(Loan $loan): RedirectResponse
    {
        return DB::transaction(function () use ($loan): RedirectResponse {
            $lockedLoan = Loan::lockForUpdate()->findOrFail($loan->id);

            if ($lockedLoan->status === 'dikembalikan') {
                return redirect()
                    ->route('loans.index')
                    ->with('error', 'Barang pada transaksi ini sudah dikembalikan sebelumnya.');
            }

            $item = Item::lockForUpdate()->findOrFail($lockedLoan->item_id);

            $lockedLoan->update([
                'status' => 'dikembalikan',
                'return_date' => now(),
            ]);

            $item->increment('stock', $lockedLoan->quantity);

            return redirect()
                ->route('loans.index')
                ->with('success', 'Barang berhasil ditandai dikembalikan dan stok telah ditambahkan kembali.');
        });
    }
}
