<x-guest-layout>
    <div class="auth-heading">
        <h1>تسجيل الدخول</h1>
        <p>سجّل الدخول لمتابعة إدارة المكتبة.</p>
    </div>
    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif
    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="auth-field">
            <label for="email">البريد الإلكتروني</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" dir="ltr">
            @error('email') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="auth-field">
            <label for="password">كلمة المرور</label>
            <input id="password" name="password" type="password" required autocomplete="current-password">
            @error('password') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="auth-options">
            <label class="remember-option" for="remember">
                <input id="remember" type="checkbox" name="remember" value="1">
                <span>تذكرني</span>
            </label>
            @if (Route::has('password.request'))
                <a class="text-link" href="{{ route('password.request') }}">نسيت كلمة المرور؟</a>
            @endif
        </div>

        <button class="button button-primary auth-submit" type="submit">دخول</button>
    </form>
    @if (Route::has('register'))
        <p class="auth-footer">ليس لديك حساب؟ <a class="text-link" href="{{ route('register') }}">إنشاء حساب جديد</a></p>
    @endif
</x-guest-layout>
