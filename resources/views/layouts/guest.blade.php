<!DOCTYPE html>
<html lang="ar" dir="rtl">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>نظام إدارة المكتبة | مكتبة</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased auth-page">
        <div class="auth-shell">
            <a class="brand auth-brand" href="{{ route('login') }}">
                <span class="brand-mark" aria-hidden="true">ك</span>
                <span>مكتبة</span>
            </a>
            <div class="auth-panel">
                <x-ui.flash />
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
