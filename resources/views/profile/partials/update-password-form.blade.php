<section>
    <header class="profile-section-heading">
        <h2>تغيير كلمة المرور</h2>
        <p>استخدم كلمة مرور قوية لا تقل عن الحد الأدنى المسموح.</p>
    </header>

    <form method="post" action="{{ route('password.update') }}">
        @csrf
        @method('put')

        <div class="form-field">
            <label for="update_password_current_password">كلمة المرور الحالية <span class="required">*</span></label>
            <input id="update_password_current_password" name="current_password" type="password" required autocomplete="current-password">
            @error('current_password', 'updatePassword') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="form-field">
            <label for="update_password_password">كلمة المرور الجديدة <span class="required">*</span></label>
            <input id="update_password_password" name="password" type="password" required autocomplete="new-password">
            @error('password', 'updatePassword') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="form-field">
            <label for="update_password_password_confirmation">تأكيد كلمة المرور <span class="required">*</span></label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">
        </div>

        <div class="form-actions">
            <button class="button button-primary" type="submit">تحديث كلمة المرور</button>
        </div>
    </form>
</section>
