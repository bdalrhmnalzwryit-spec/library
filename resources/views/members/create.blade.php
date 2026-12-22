@extends('layouts.app')

@section('title', 'إضافة عضو')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">إدارة المستفيدين</p>
            <h1>إضافة عضو</h1>
            <p class="muted">أدخل بيانات العضو الجديد.</p>
        </div>
    </div>

    <section class="panel form-panel">
        <form method="POST" action="{{ route('members.store') }}">
            @csrf
            @include('members._form', ['submitLabel' => 'حفظ العضو'])
        </form>
    </section>
@endsection
