<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        $statusValue = $request->query('status', 'all');
        $searchValue = $request->query('search', '');
        $status = is_string($statusValue) && in_array($statusValue, ['all', 'active', 'overdue', 'returned'], true)
            ? $statusValue
            : 'all';
        $search = is_string($searchValue) ? trim($searchValue) : '';

        $loans = Loan::with(['book', 'member'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->whereHas('book', function ($bookQuery) use ($search): void {
                        $bookQuery->where('title', 'like', "%{$search}%")
                            ->orWhere('author', 'like', "%{$search}%")
                            ->orWhere('isbn', 'like', "%{$search}%");
                    })->orWhereHas('member', function ($memberQuery) use ($search): void {
                        $mem berQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
                });
            })
            ->when($status === 'active', fn ($query) => $query->active())
            ->when($status === 'overdue', fn ($query) => $query->overdue())
            ->when($status === 'returned', fn ($query) => $query->where('status', Loan::STATUS_RETURNED))
            ->latest('loan_date')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('loans.index', compact('loans', 'search', 'status'));
    }

    public function create()
    {
        $books = Book::query()
            ->where('available_copies', '>', 0)
            ->orderBy('title')
            ->get();
        $members = Member::query()->orderBy('name')->get();

        return view('loans.create', compact('books', 'members'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'book_id' => ['required', 'integer', 'exists:books,id'],
            'member_id' => ['required', 'integer', 'exists:members,id'],
            'loan_date' => ['required', 'date'],
            'due_date' => ['required', 'date', 'after_or_equal:loan_date'],
        ], [
            'required' => 'حقل :attribute مطلوب.',
            'exists' => 'الاختيار المحدد في :attribute غير صالح.',
            'date' => 'يرجى إدخال تاريخ صحيح.',
            'after_or_equal' => 'يجب أن يكون تاريخ الاستحقاق في يوم الإعارة أو بعده.',
        ], [
            'book_id' => 'الكتاب',
            'member_id' => 'العضو',
            'loan_date' => 'تاريخ الإعارة',
            'due_date' => 'تاريخ الاستحقاق',
        ]);

        DB::transaction(function () use ($data): void {
            $book = Book::query()->lockForUpdate()->findOrFail($data['book_id']);

            if ($book->available_copies < 1) {
                throw ValidationException::withMessages([
                    'book_id' => 'لا توجد نسخ متاحة من هذا الكتاب.',
                ]);
            }

            $book->decrement('available_copies');
            Loan::create($data + ['status' => Loan::STATUS_ACTIVE]);
        });

        return redirect()
            ->route('loans.index')
            ->with('success', 'تم تسجيل الإعارة بنجاح.');
    }

    public function returnBook(Loan $loan)
    {
        DB::transaction(function () use ($loan): void {
            $loan = Loan::query()->lockForUpdate()->findOrFail($loan->id);

            if ($loan->status !== Loan::STATUS_ACTIVE || $loan->returned_at !== null) {
                throw ValidationException::withMessages([
                    'loan' => 'تم تسجيل إرجاع هذا الكتاب مسبقًا.',
                ]);
            }

            $book = Book::query()->lockForUpdate()->findOrFail($loan->book_id);

            if ($book->available_copies >= $book->copies) {
                throw ValidationException::withMessages([
                    'loan' => 'تعذر تسجيل الإرجاع بسبب عدم تطابق أعداد النسخ.',
                ]);
            }

            $book->increment('available_copies');
            $loan->update([
                'returned_at' => today(),
                'status' => Loan::STATUS_RETURNED,
            ]);
        });

        return redirect()
            ->route('loans.index')
            ->with('success', 'تم تسجيل إرجاع الكتاب بنجاح.');
    }
}
