<x-guest-layout>
    <div class="auth-heading">
        <h1>استعادة كلمة المرور</h1>
        <p>أدخل بريدك الإلكتروني وسنرسل إليك رابطًا لاختيار كلمة مرور جديدة.</p>
    </div>

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="auth-field">
            <label for="email">البريد الإلكتروني</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" dir="ltr">
            @error('email') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <button class="button button-primary auth-submit" type="submit">إرسال رابط الاستعادة</button>
    </form>

    <p class="auth-footer"><a class="text-link" href="{{ route('login') }}">العودة إلى تسجيل الدخول</a></p>
</x-guest-layout>
