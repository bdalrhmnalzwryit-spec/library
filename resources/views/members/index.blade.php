@extends('layouts.app')

@section('title', 'الأعضاء')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">إدارة المستفيدين</p>
            <h1>الأعضاء</h1>
            <p class="muted">إدارة بيانات أعضاء المكتبة والبحث عنهم.</p>
        </div>
        <a class="button button-primary" href="{{ route('members.create') }}">
            <x-ui.icon name="plus" />
            إضافة عضو
        </a>
    </div>

    <section class="panel">
        <form class="search-form" method="GET" action="{{ route('members.index') }}">
            <label class="sr-only" for="search">ابحث عن عضو</label>
            <div class="search-input-wrap">
                <x-ui.icon name="search" />
                <input id="search" name="search" type="search" value="{{ $search }}" placeholder="ابحث بالاسم أو البريد أو الهاتف...">
            </div>
            <button class="button button-secondary" type="submit">بحث</button>
            @if ($search !== '')
                <a class="button button-quiet" href="{{ route('members.index') }}">إلغاء البحث</a>
            @endif
        </form>

        <div class="table-summary">
            <span>النتائج</span>
            <strong>{{ number_format($members->total()) }}</strong>
            <span>عضو</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>الاسم</th>
                        <th>البريد الإلكتروني</th>
                        <th>الهاتف</th>
                        <th>العنوان</th>
                        <th>الإعارات</th>
                        <th><span class="sr-only">الإجراءات</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($members as $member)
                        <tr>
                            <td class="book-title">{{ $member->name }}</td>
                            <td dir="ltr" class="ltr-cell">{{ $member->email }}</td>
                            <td dir="ltr" class="ltr-cell">{{ $member->phone ?: '—' }}</td>
                            <td class="address-cell">{{ $member->address ?: '—' }}</td>
                            <td>
                                <span class="member-loan-count">{{ $member->loans_count }}</span>
                                @if ($member->active_loans_count > 0)
                                    <small class="member-active-count">{{ $member->active_loans_count }} نشطة</small>
                                @endif
                            </td>
                            <td>
                                <div class="row-actions">
                                    <a class="text-link" href="{{ route('members.loans.index', $member) }}">سجل الإعارات</a>
                                    <a class="text-link" href="{{ route('members.edit', $member) }}">تعديل</a>
                                    <form method="POST" action="{{ route('members.destroy', $member) }}" onsubmit="return confirm('هل أنت متأكد من حذف هذا العضو؟')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-link text-danger" type="submit">حذف</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <x-ui.empty-state
                                    :title="$search !== '' ? 'لا توجد نتائج مطابقة' : 'لا يوجد أعضاء بعد'"
                                    :message="$search !== '' ? 'جرّب البحث باسم أو بريد مختلف.' : 'أضف أول عضو إلى المكتبة لتتمكن من تسجيل الإعارات.'"
                                    icon="users"
                                />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($members->hasPages())
            <div class="pagination-wrap">{{ $members->links() }}</div>
        @endif
    </section>
@endsection
