<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'إدارة المكتبة') | مكتبة</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="app-body">
    <input class="sidebar-toggle-checkbox" id="sidebar-toggle" type="checkbox" aria-label="فتح القائمة الجانبية">
    <label class="sidebar-overlay" for="sidebar-toggle" aria-label="إغلاق القائمة الجانبية"></label>
    @include('layouts.navigation')

    <div class="main-shell">
        <header class="topbar">
            <div class="topbar-start">
                <label class="mobile-menu-button" for="sidebar-toggle" aria-label="فتح القائمة">
                    <span></span><span></span><span></span>
                </label>
                <div class="topbar-title">
                    <span>منصة إدارة المكتبة</span>
                    <strong>@yield('title', 'لوحة التحكم')</strong>
                </div>
            </div>

            <div class="topbar-actions">
                <a class="notification-link" href="{{ route('loans.index', ['status' => 'overdue']) }}" aria-label="الإعارات المتأخرة">
                    <x-ui.icon name="bell" />
                    <span>التنبيهات</span>
                    @if (($overdueLoansCount ?? 0) > 0)
                        <span class="notification-count">{{ $overdueLoansCount }}</span>
                    @endif
                </a>
                <a class="topbar-profile" href="{{ route('profile.edit') }}">
                    <span class="user-avatar">{{ \Illuminate\Support\Str::substr(Auth::user()->name, 0, 1) }}</span>
                    <span class="topbar-user-info">
                        <strong>{{ Auth::user()->name }}</strong>
                        <small>الملف الشخصي</small>
                    </span>
                    <x-ui.icon name="chevron" class="ui-icon" />
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="icon-button logout-button" type="submit" aria-label="تسجيل الخروج" title="تسجيل الخروج">
                        <x-ui.icon name="logout" />
                    </button>
                </form>
            </div>
        </header>

        <main class="page-content">
            <x-ui.flash />
            @isset($header)
                <div class="slot-header">{{ $header }}</div>
            @endisset

            @if (isset($slot))
                {{ $slot }}
            @else
                @yield('content')
            @endif
        </main>
        <footer class="app-footer">نظام إدارة المكتبة <span>•</span> جميع الحقوق محفوظة {{ now()->year }}</footer>
    </div>
</body>
</html>
