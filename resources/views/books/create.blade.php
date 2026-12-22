@extends('layouts.app')

@section('title', 'إضافة كتاب')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">إدارة المجموعات</p>
            <h1>إضافة كتاب</h1>
            <p class="muted">أدخل بيانات الكتاب لإضافته إلى المكتبة.</p>
        </div>
    </div>

    <section class="panel form-panel">
        <form method="POST" action="{{ route('books.store') }}">
            @csrf
            @include('books._form', ['submitLabel' => 'حفظ الكتاب'])
        </form>
    </section>
@endsection
