<x-guest-layout>
    <div class="auth-heading">
        <h1>تأكيد البريد الإلكتروني</h1>
        <p>شكرًا لتسجيلك. افتح الرابط المرسل إلى بريدك الإلكتروني لتأكيده.</p>
    </div>

    @if (session('status') === 'verification-link-sent')
        <div class="alert alert-success" role="status">أرسلنا رابط تأكيد جديدًا إلى بريدك الإلكتروني.</div>
    @endif

    <div class="auth-actions">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button class="button button-primary" type="submit">إعادة إرسال رابط التأكيد</button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="button button-quiet" type="submit">تسجيل الخروج</button>
        </form>
    </div>
</x-guest-layout>
