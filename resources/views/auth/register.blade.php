<x-guest-layout>
    <div class="auth-heading">
        <h1>إنشاء حساب</h1>
        <p>أنشئ حسابك لبدء إدارة المكتبة.</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="auth-field">
            <label for="name">الاسم</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name">
            @error('name') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="auth-field">
            <label for="email">البريد الإلكتروني</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username" dir="ltr">
            @error('email') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="auth-field">
            <label for="password">كلمة المرور</label>
            <input id="password" name="password" type="password" required autocomplete="new-password">
            @error('password') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="auth-field">
            <label for="password_confirmation">تأكيد كلمة المرور</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">
        </div>

        <button class="button button-primary auth-submit" type="submit">إنشاء الحساب</button>
    </form>

    <p class="auth-footer">لديك حساب بالفعل؟ <a class="text-link" href="{{ route('login') }}">تسجيل الدخول</a></p>
</x-guest-layout>
