@extends('layouts.app')

@section('title', 'تعديل عضو')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">إدارة المستفيدين</p>
            <h1>تعديل عضو</h1>
            <p class="muted">حدّث بيانات «{{ $member->name }}».</p>
        </div>
    </div>

    <section class="panel form-panel">
        <form method="POST" action="{{ route('members.update', $member) }}">
            @csrf
            @method('PUT')
            @include('members._form', ['submitLabel' => 'حفظ التعديلات'])
        </form>
    </section>
@endsection
