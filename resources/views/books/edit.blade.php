@extends('layouts.app')

@section('title', 'تعديل كتاب')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">إدارة المجموعات</p>
            <h1>تعديل كتاب</h1>
            <p class="muted">حدّث بيانات «{{ $book->title }}».</p>
        </div>
    </div>

    <section class="panel form-panel">
        <form method="POST" action="{{ route('books.update', $book) }}">
            @csrf
            @method('PUT')
            @include('books._form', ['submitLabel' => 'حفظ التعديلات'])
        </form>
    </section>
@endsection
