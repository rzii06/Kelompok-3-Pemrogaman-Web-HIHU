<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Loan;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the inventory dashboard summary and recent loan history.
     */
    public function index(): View
    {
        $totalItems = Item::count();
        $totalStock = (int) Item::sum('stock');
        $activeLoansCount = Loan::where('status', 'dipinjam')->count();
        $returnedLoansCount = Loan::where('status', 'dikembalikan')->count();

        $recentLoans = Loan::with(['item.category', 'user'])
            ->latest('loan_date')
            ->latest('id')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalItems',
            'totalStock',
            'activeLoansCount',
            'returnedLoansCount',
            'recentLoans'
        ));
    }
}
