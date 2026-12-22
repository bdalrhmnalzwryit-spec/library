@extends('layouts.app')

@section('title', 'لوحة التحكم')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">نظرة عامة</p>
            <h1>مرحبًا، {{ Auth::user()->name }}</h1>
            <p class="muted">إليك ملخص حركة المكتبة وحالة المجموعات.</p>
        </div>
        <a class="button button-primary" href="{{ route('loans.create') }}">
            <x-ui.icon name="plus" />
            تسجيل إعارة
        </a>
    </div>

    <section class="stats-grid" aria-label="إحصاءات المكتبة">
        <x-ui.stat-card label="إجمالي الكتب" :value="$stats['books']" icon="book" hint="عنوان مسجل" />
        <x-ui.stat-card label="إجمالي الأعضاء" :value="$stats['members']" icon="users" tone="blue" hint="عضو مسجل" />
        <x-ui.stat-card label="إجمالي النسخ" :value="$stats['copies']" icon="book" tone="blue" hint="نسخة في المكتبة" />
        <x-ui.stat-card label="النسخ المتاحة" :value="$stats['available_copies']" icon="check" tone="teal" hint="جاهزة للإعارة" />
        <x-ui.stat-card label="النسخ المعارة" :value="$stats['borrowed_copies']" icon="loan" hint="خارج المكتبة حاليًا" />
        <x-ui.stat-card label="الإعارات النشطة" :value="$stats['active_loans']" icon="clock" tone="amber" hint="لم تُرجع بعد" />
        <x-ui.stat-card label="الإعارات المتأخرة" :value="$stats['overdue_loans']" icon="alert" tone="red" hint="تجاوزت تاريخ الاستحقاق" />
    </section>

    <section class="dashboard-grid">
        <article class="chart-panel">
            <div class="dashboard-panel-heading">
                <div>
                    <h2>حالة النسخ</h2>
                    <p>مقارنة النسخ المتاحة بالنسخ المعارة</p>
                </div>
                <span class="stat-icon"><x-ui.icon name="book" /></span>
            </div>
            <div class="copy-chart">
                <div class="copy-chart-summary">
                    <strong>{{ $availabilityPercentage }}٪</strong>
                    <span>من نسخ المكتبة متاحة</span>
                </div>
                <div class="copy-chart-track" role="img" aria-label="نسبة النسخ المتاحة {{ $availabilityPercentage }} بالمئة">
                    <div class="copy-chart-fill" style="width: {{ $availabilityPercentage }}%"></div>
                </div>
                <div class="copy-chart-legend">
                    <span class="legend-item"><span class="legend-dot"></span>{{ number_format($stats['available_copies']) }} نسخة متاحة</span>
                    <span class="legend-item"><span class="legend-dot borrowed"></span>{{ number_format($stats['borrowed_copies']) }} نسخة معارة</span>
                </div>
            </div>
        </article>

        <article class="chart-panel">
            <div class="dashboard-panel-heading">
                <div>
                    <h2>إجراءات سريعة</h2>
                    <p>انتقل مباشرة إلى المهام اليومية</p>
                </div>
            </div>
            <div class="quick-actions">
                <a class="quick-action" href="{{ route('books.create') }}">
                    <span class="stat-icon"><x-ui.icon name="plus" /></span>
                    إضافة كتاب جديد
                </a>
                <a class="quick-action" href="{{ route('members.create') }}">
                    <span class="stat-icon"><x-ui.icon name="users" /></span>
                    تسجيل عضو جديد
                </a>
                <a class="quick-action" href="{{ route('loans.create') }}">
                    <span class="stat-icon"><x-ui.icon name="loan" /></span>
                    إنشاء إعارة
                </a>
                <a class="quick-action" href="{{ route('loans.index', ['status' => 'overdue']) }}">
                    <span class="stat-icon"><x-ui.icon name="bell" /></span>
                    متابعة الإعارات المتأخرة
                </a>
            </div>
        </article>
    </section>

    <section class="dashboard-grid">
        <article class="chart-panel">
            <div class="dashboard-panel-heading">
                <div>
                    <h2>أحدث الكتب</h2>
                    <p>آخر الكتب المضافة إلى المكتبة</p>
                </div>
                <a class="text-link" href="{{ route('books.index') }}">عرض الكل</a>
            </div>
            <div class="table-wrap">
                <table class="recent-table">
                    <thead>
                        <tr>
                            <th>الكتاب</th>
                            <th>التصنيف</th>
                            <th>المتاح</th>
                            <th>الحالة</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentBooks as $book)
                            <tr>
                                <td>
                                    <a class="recent-book-title" href="{{ route('books.edit', $book) }}">
                                        <strong>{{ $book->title }}</strong>
                                        <small>{{ $book->author }}</small>
                                    </a>
                                </td>
                                <td>{{ $book->category ?: 'غير مصنف' }}</td>
                                <td>{{ $book->available_copies }} من {{ $book->copies }}</td>
                                <td>
                                    <span class="availability {{ $book->available_copies > 0 ? 'is-available' : 'is-unavailable' }}">
                                        {{ $book->available_copies > 0 ? 'متاح' : 'غير متاح' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4"><x-ui.empty-state title="لا توجد كتب بعد" message="أضف أول كتاب ليظهر هنا." /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>

        <article class="chart-panel">
            <div class="dashboard-panel-heading">
                <div>
                    <h2>أحدث الإعارات</h2>
                    <p>آخر حركات الإعارة المسجلة</p>
                </div>
                <a class="text-link" href="{{ route('loans.index') }}">عرض الكل</a>
            </div>
            <div class="table-wrap">
                <table class="recent-table">
                    <thead>
                        <tr>
                            <th>الكتاب والعضو</th>
                            <th>الاستحقاق</th>
                            <th>الحالة</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentLoans as $loan)
                            <tr>
                                <td>
                                    <span class="recent-book-title">
                                        <strong>{{ $loan->book->title }}</strong>
                                        <small>{{ $loan->member->name }}</small>
                                    </span>
                                </td>
                                <td>{{ $loan->due_date->format('Y-m-d') }}</td>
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
                            <tr><td colspan="3"><x-ui.empty-state title="لا توجد إعارات" message="ستظهر هنا أحدث الإعارات المسجلة." icon="loan" /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>
    </section>
@endsection
