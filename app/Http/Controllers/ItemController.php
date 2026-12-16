<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource with optional search by name or item code.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $items = Item::with('category')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('item_code', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('items.index', compact('items', 'search', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('items.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreItemRequest $request): RedirectResponse
    {
        Item::create($request->validated());

        return redirect()
            ->route('items.index')
            ->with('success', 'Barang inventaris berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Item $item): View
    {
        $item->load(['category', 'loans.user']);

        return view('items.show', compact('item'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Item $item): View
    {
        $categories = Category::orderBy('name')->get();

        return view('items.edit', compact('item', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateItemRequest $request, Item $item): RedirectResponse
    {
        $item->update($request->validated());

        return redirect()
            ->route('items.index')
            ->with('success', 'Barang inventaris berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Item $item): RedirectResponse
    {
        if ($item->loans()->where('status', 'dipinjam')->exists()) {
            return redirect()
                ->route('items.index')
                ->with('error', 'Barang tidak dapat dihapus karena masih memiliki transaksi peminjaman aktif.');
        }

        try {
            $item->delete();

            return redirect()
                ->route('items.index')
                ->with('success', 'Barang inventaris berhasil dihapus.');
        } catch (Throwable) {
            return redirect()
                ->route('items.index')
                ->with('error', 'Terjadi kesalahan saat menghapus barang inventaris.');
        }
    }
}
