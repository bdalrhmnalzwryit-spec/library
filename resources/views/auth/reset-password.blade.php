<x-guest-layout>
    <div class="auth-heading">
        <h1>تعيين كلمة مرور جديدة</h1>
        <p>أدخل بريدك الإلكتروني وكلمة المرور الجديدة.</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="auth-field">
            <label for="email">البريد الإلكتروني</label>
            <input id="email" name="email" type="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username" dir="ltr">
            @error('email') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="auth-field">
            <label for="password">كلمة المرور الجديدة</label>
            <input id="password" name="password" type="password" required autocomplete="new-password">
            @error('password') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="auth-field">
            <label for="password_confirmation">تأكيد كلمة المرور</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">
        </div>

        <button class="button button-primary auth-submit" type="submit">حفظ كلمة المرور</button>
    </form>
</x-guest-layout>
