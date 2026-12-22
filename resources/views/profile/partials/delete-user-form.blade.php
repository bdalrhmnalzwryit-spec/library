<section>
    <header class="profile-section-heading">
        <h2>حذف الحساب</h2>
        <p>سيؤدي حذف الحساب إلى تسجيل خروجك وإزالة حساب الدخول نهائيًا.</p>
    </header>

    <form method="post" action="{{ route('profile.destroy') }}" onsubmit="return confirm('هل أنت متأكد من حذف الحساب؟ لا يمكن التراجع عن هذا الإجراء.')">
        @csrf
        @method('delete')

        <div class="form-field">
            <label for="delete_password">أدخل كلمة المرور للتأكيد <span class="required">*</span></label>
            <input id="delete_password" name="password" type="password" required autocomplete="current-password">
            @error('password', 'userDeletion') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="form-actions">
            <button class="button button-danger" type="submit">حذف الحساب نهائيًا</button>
        </div>
    </form>
</section>
