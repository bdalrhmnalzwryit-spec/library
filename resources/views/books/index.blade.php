@extends('layouts.app')

@section('title', 'الكتب')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">إدارة المجموعات</p>
            <h1>الكتب</h1>
            <p class="muted">استعرض بيانات الكتب والنسخ المتاحة في المكتبة.</p>
        </div>
        <a class="button button-primary" href="{{ route('books.create') }}">
            <x-ui.icon name="plus" />
            إضافة كتاب
        </a>
    </div>

    <section class="panel">
        <form class="search-form" method="GET" action="{{ route('books.index') }}">
            <label class="sr-only" for="search">ابحث عن كتاب</label>
            <div class="search-input-wrap">
                <x-ui.icon name="search" />
                <input id="search" name="search" type="search" value="{{ $search }}" placeholder="ابحث بالعنوان أو المؤلف أو ISBN...">
            </div>
            <label class="sr-only" for="category">تصفية حسب التصنيف</label>
            <select id="category" name="category" class="filter-select">
                <option value="">كل التصنيفات</option>
                @foreach ($categories as $bookCategory)
                    <option value="{{ $bookCategory }}" @selected($category === $bookCategory)>{{ $bookCategory }}</option>
                @endforeach
            </select>
            <button class="button button-secondary" type="submit">بحث</button>
            @if ($search !== '' || $category !== '')
                <a class="button button-quiet" href="{{ route('books.index') }}">مسح التصفية</a>
            @endif
        </form>

        <div class="table-summary">
            <span>النتائج</span>
            <strong>{{ number_format($books->total()) }}</strong>
            <span>كتاب</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>عنوان الكتاب</th>
                        <th>المؤلف</th>
                        <th>ISBN</th>
                        <th>التصنيف</th>
                        <th>سنة النشر</th>
                        <th>النسخ المتاحة</th>
                        <th><span class="sr-only">الإجراءات</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($books as $book)
                        <tr>
                            <td class="book-title">{{ $book->title }}</td>
                            <td>{{ $book->author }}</td>
                            <td dir="ltr" class="ltr-cell">{{ $book->isbn }}</td>
                            <td><span class="category-pill">{{ $book->category ?: 'غير مصنف' }}</span></td>
                            <td>{{ $book->publish_year ?: '—' }}</td>
                            <td>
                                <span class="availability {{ $book->available_copies > 0 ? 'is-available' : 'is-unavailable' }}">
                                    {{ $book->available_copies }} من {{ $book->copies }}
                                </span>
                            </td>
                            <td>
                                <div class="row-actions">
                                    <a class="text-link" href="{{ route('books.loans.index', $book) }}">سجل الإعارات</a>
                                    <a class="text-link" href="{{ route('books.edit', $book) }}">تعديل</a>
                                    <form method="POST" action="{{ route('books.destroy', $book) }}" onsubmit="return confirm('هل أنت متأكد من حذف هذا الكتاب؟')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-link text-danger" type="submit">حذف</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <x-ui.empty-state
                                    :title="$search !== '' || $category !== '' ? 'لا توجد نتائج مطابقة' : 'لا توجد كتب بعد'"
                                    :message="$search !== '' || $category !== '' ? 'غيّر عبارة البحث أو التصنيف وحاول مجددًا.' : 'أضف أول كتاب إلى المكتبة لتبدأ بإدارة مجموعتك.'"
                                />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($books->hasPages())
            <div class="pagination-wrap">{{ $books->links() }}</div>
        @endif
    </section>
@endsection
