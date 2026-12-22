@extends('layouts.app')

@section('title', 'الملف الشخصي')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">إعدادات الحساب</p>
            <h1>الملف الشخصي</h1>
            <p class="muted">حدّث بياناتك، أو غيّر كلمة المرور، أو احذف الحساب.</p>
        </div>
    </div>

    <div class="profile-sections">
        <section class="panel form-panel">
            @include('profile.partials.update-profile-information-form')
        </section>
        <section class="panel form-panel">
            @include('profile.partials.update-password-form')
        </section>
        <section class="panel form-panel profile-danger-panel">
            @include('profile.partials.delete-user-form')
        </section>
    </div>
@endsection
