@extends('layouts.app')

@section('title', 'الإعارات')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">حركة المكتبة</p>
            <h1>الإعارات</h1>
            <p class="muted">تابع الكتب المعارة ومواعيد إرجاعها.</p>
        </div>
        <a class="button button-primary" href="{{ route('loans.create') }}">
            <x-ui.icon name="plus" />
            تسجيل إعارة
        </a>
    </div>

    <section class="panel">
        <nav class="filter-tabs" aria-label="تصفية الإعارات">
            <a class="{{ $status === 'all' ? 'selected' : '' }}" href="{{ route('loans.index', array_filter(['search' => $search])) }}">الكل</a>
            <a class="{{ $status === 'active' ? 'selected' : '' }}" href="{{ route('loans.index', array_filter(['status' => 'active', 'search' => $search])) }}">النشطة</a>
            <a class="{{ $status === 'overdue' ? 'selected' : '' }}" href="{{ route('loans.index', array_filter(['status' => 'overdue', 'search' => $search])) }}">المتأخرة</a>
            <a class="{{ $status === 'returned' ? 'selected' : '' }}" href="{{ route('loans.index', array_filter(['status' => 'returned', 'search' => $search])) }}">المُعادة</a>
        </nav>

        <form class="search-form" method="GET" action="{{ route('loans.index') }}">
            @if ($status !== 'all')
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <label class="sr-only" for="loan-search">ابحث في الإعارات</label>
            <div class="search-input-wrap">
                <x-ui.icon name="search" />
                <input id="loan-search" name="search" type="search" value="{{ $search }}" placeholder="ابحث باسم الكتاب أو العضو...">
            </div>
            <button class="button button-secondary" type="submit">بحث</button>
            @if ($search !== '')
                <a class="button button-quiet" href="{{ route('loans.index', $status === 'all' ? [] : ['status' => $status]) }}">مسح البحث</a>
            @endif
        </form>

        <div class="table-summary">
            <span>النتائج</span>
            <strong>{{ number_format($loans->total()) }}</strong>
            <span>إعارة</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>الكتاب</th>
                        <th>العضو</th>
                        <th>تاريخ الإعارة</th>
                        <th>تاريخ الاستحقاق</th>
                        <th>تاريخ الإرجاع</th>
                        <th>الحالة</th>
                        <th><span class="sr-only">الإجراءات</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($loans as $loan)
                        <tr>
                            <td class="book-title"><a href="{{ route('books.loans.index', $loan->book) }}">{{ $loan->book->title }}</a></td>
                            <td><a class="text-link" href="{{ route('members.loans.index', $loan->member) }}">{{ $loan->member->name }}</a></td>
                            <td>{{ $loan->loan_date->format('Y-m-d') }}</td>
                            <td>{{ $loan->due_date->format('Y-m-d') }}</td>
                            <td>{{ $loan->returned_at?->format('Y-m-d') ?? '—' }}</td>
                            <td>
                                @if ($loan->status === \App\Models\Loan::STATUS_RETURNED)
                                    <span class="status-badge status-returned">مُعادة</span>
                                @elseif ($loan->due_date->lt(today()))
                                    <span class="status-badge status-overdue">متأخرة</span>
                                @else
                                    <span class="status-badge status-active">نشطة</span>
                                @endif
                            </td>
                            <td>
                                @if ($loan->status === \App\Models\Loan::STATUS_ACTIVE)
                                    <form method="POST" action="{{ route('loans.return', $loan) }}" onsubmit="return confirm('تأكيد تسجيل إرجاع الكتاب؟')">
                                        @csrf
                                        <button class="button button-secondary button-small" type="submit">
                                            <x-ui.icon name="check" />
                                            تسجيل الإرجاع
                                        </button>
                                    </form>
                                @else
                                    <span class="muted">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <x-ui.empty-state
                                    :title="$search !== '' ? 'لا توجد نتائج مطابقة' : 'لا توجد إعارات في هذا العرض'"
                                    :message="$search !== '' ? 'غيّر عبارة البحث وحاول مجددًا.' : 'يمكنك تسجيل إعارة جديدة من الزر أعلاه.'"
                                    icon="loan"
                                />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($loans->hasPages())
            <div class="pagination-wrap">{{ $loans->links() }}</div>
        @endif
    </section>
@endsection
