<x-guest-layout>
    <div class="auth-heading">
        <h1>تأكيد كلمة المرور</h1>
        <p>هذه صفحة محمية. أدخل كلمة المرور للتأكد من هويتك قبل المتابعة.</p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <div class="auth-field">
            <label for="password">كلمة المرور</label>
            <input id="password" name="password" type="password" required autofocus autocomplete="current-password">
            @error('password') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <button class="button button-primary auth-submit" type="submit">تأكيد</button>
    </form>
</x-guest-layout>
