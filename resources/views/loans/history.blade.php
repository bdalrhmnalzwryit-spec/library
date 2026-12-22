@extends('layouts.app')

@section('title', 'سجل الإعارات')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">{{ $historyType === 'member' ? 'سجل العضو' : 'سجل الكتاب' }}</p>
            <h1>سجل إعارات {{ $historyType === 'member' ? 'العضو' : 'الكتاب' }}</h1>
            <p class="muted">{{ $recordName }}</p>
        </div>
        <a class="button button-quiet" href="{{ $backUrl }}">العودة</a>
    </div>

    <section class="panel">
        <nav class="filter-tabs" aria-label="تصفية سجل الإعارات">
            @foreach (['all' => 'الكل', 'active' => 'النشطة', 'overdue' => 'المتأخرة', 'returned' => 'المُعادة'] as $filter => $label)
                <a class="{{ $status === $filter ? 'selected' : '' }}"
                   href="{{ route($historyRoute, array_merge([$historyParameter => $historyEntity], $filter === 'all' ? [] : ['status' => $filter])) }}">
                    {{ $label }}
                </a>
            @endforeach
        </nav>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        @if ($historyType === 'member')
                            <th>الكتاب</th>
                        @else
                            <th>العضو</th>
                        @endif
                        <th>تاريخ الإعارة</th>
                        <th>تاريخ الاستحقاق</th>
                        <th>تاريخ الإرجاع</th>
                        <th>الحالة</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($loans as $loan)
                        <tr>
                            @if ($historyType === 'member')
                                <td class="book-title">{{ $loan->book->title }}</td>
                            @else
                                <td>{{ $loan->member->name }}</td>
                            @endif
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
                        </tr>
                    @empty
                        <tr>
                            <td class="empty-state" colspan="5">
                                <strong>لا يوجد سجل إعارات مطابق</strong>
                                <span>ستظهر هنا الإعارات المسجلة لهذا {{ $historyType === 'member' ? 'العضو' : 'الكتاب' }}.</span>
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
