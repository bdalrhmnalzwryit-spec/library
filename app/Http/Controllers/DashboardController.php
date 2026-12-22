<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCopies = (int) Book::sum('copies');
        $availableCopies = (int) Book::sum('available_copies');

        $stats = [
            'books' => Book::count(),
            'copies' => $totalCopies,
            'available_copies' => $availableCopies,
            'borrowed_copies' => max(0, $totalCopies - $availableCopies),
            'members' => Member::count(),
            'active_loans' => Loan::active()->count(),
            'overdue_loans' => Loan::overdue()->count(),
        ];

        $availabilityPercentage = $totalCopies > 0
            ? min(100, (int) round($availableCopies / $totalCopies * 100))
            : 0;

        $recentBooks = Book::query()
            ->latest('created_at')
            ->latest('id')
            ->limit(5)
            ->get();

        $recentLoans = Loan::with(['book', 'member'])
            ->latest('loan_date')
            ->latest('id')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'availabilityPercentage',
            'recentBooks',
            'recentLoans',
            'stats',
        ));
    }
}
