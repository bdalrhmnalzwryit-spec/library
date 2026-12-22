<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LoanHistoryController extends Controller
{
    public function member(Request $request, Member $member): View
    {
        return $this->showHistory(
            $request,
            Loan::query()->where('member_id', $member->id),
            'member',
            'member',
            $member,
            $member->name,
            route('members.index'),
            'members.loans.index',
        );
    }

    public function book(Request $request, Book $book): View
    {
        return $this->showHistory(
            $request,
            Loan::query()->where('book_id', $book->id),
            'book',
            'book',
            $book,
            $book->title,
            route('books.index'),
            'books.loans.index',
        );
    }

    private function showHistory(
        Request $request,
        Builder $query,
        string $historyType,
        string $historyParameter,
        Book|Member $historyEntity,
        string $recordName,
        string $backUrl,
        string $historyRoute,
    ): View {
        $status = $request->query('status', 'all');

        if (! in_array($status, ['all', 'active', 'overdue', 'returned'], true)) {
            $status = 'all';
        }

        $loans = $query
            ->with(['book', 'member'])
            ->when($status === 'active', fn (Builder $query) => $query->active())
            ->when($status === 'overdue', fn (Builder $query) => $query->overdue())
            ->when($status === 'returned', fn (Builder $query) => $query->where('status', Loan::STATUS_RETURNED))
            ->latest('loan_date')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('loans.history', compact(
            'backUrl',
            'historyRoute',
            'historyEntity',
            'historyParameter',
            'historyType',
            'loans',
            'recordName',
            'status',
        ));
    }
}
