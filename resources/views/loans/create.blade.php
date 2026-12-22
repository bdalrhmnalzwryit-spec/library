@extends('layouts.app')

@section('title', 'تسجيل إعارة')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">حركة المكتبة</p>
            <h1>تسجيل إعارة</h1>
            <p class="muted">اختر العضو والكتاب وحدد موعد الإرجاع.</p>
        </div>
        <a class="button button-quiet" href="{{ route('loans.index') }}">العودة إلى الإعارات</a>
    </div>

    <section class="panel form-panel">
        @if ($books->isEmpty())
            <div class="alert alert-error" role="status"><x-ui.icon name="alert" />لا توجد كتب متاحة للإعارة حاليًا. أضف كتبًا أو سجّل إرجاعًا أولًا.</div>
        @endif
        @if ($members->isEmpty())
            <div class="alert alert-error" role="status"><x-ui.icon name="alert" />يجب إضافة عضو قبل تسجيل الإعارة.</div>
        @endif

        <form method="POST" action="{{ route('loans.store') }}">
            @csrf
            <div class="form-grid">
                <div class="form-field">
                    <label for="book_id">الكتاب <span class="required">*</span></label>
                    <select id="book_id" name="book_id" required>
                        <option value="">اختر كتابًا</option>
                        @foreach ($books as $book)
                            <option value="{{ $book->id }}" @selected(old('book_id') == $book->id)>
                                {{ $book->title }} — المتاح: {{ $book->available_copies }}
                            </option>
                        @endforeach
                    </select>
                    @error('book_id') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-field">
                    <label for="member_id">العضو <span class="required">*</span></label>
                    <select id="member_id" name="member_id" required>
                        <option value="">اختر عضوًا</option>
                        @foreach ($members as $member)
                            <option value="{{ $member->id }}" @selected(old('member_id') == $member->id)>
                                {{ $member->name }} — {{ $member->email }}
                            </option>
                        @endforeach
                    </select>
                    @error('member_id') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-field">
                    <label for="loan_date">تاريخ الإعارة <span class="required">*</span></label>
                    <input id="loan_date" name="loan_date" type="date" value="{{ old('loan_date', today()->format('Y-m-d')) }}" required>
                    @error('loan_date') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-field">
                    <label for="due_date">تاريخ الاستحقاق <span class="required">*</span></label>
                    <input id="due_date" name="due_date" type="date" value="{{ old('due_date', today()->addDays(14)->format('Y-m-d')) }}" required>
                    @error('due_date') <span class="field-error">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-actions">
                <button class="button button-primary" type="submit" @disabled($books->isEmpty() || $members->isEmpty())>حفظ الإعارة</button>
                <a class="button button-quiet" href="{{ route('loans.index') }}">إلغاء</a>
            </div>
        </form>
    </section>
@endsection
