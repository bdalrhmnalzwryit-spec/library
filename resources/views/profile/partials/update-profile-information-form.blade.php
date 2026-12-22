<section>
    <header class="profile-section-heading">
        <h2>المعلومات الشخصية</h2>
        <p>حدّث اسمك وبريدك الإلكتروني المستخدم لتسجيل الدخول.</p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}">
        @csrf
        @method('patch')

        <div class="form-field">
            <label for="name">الاسم <span class="required">*</span></label>
            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autocomplete="name">
            @error('name') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="form-field">
            <label for="email">البريد الإلكتروني <span class="required">*</span></label>
            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username" dir="ltr">
            @error('email') <span class="field-error">{{ $message }}</span> @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="verification-notice">
                    <p>لم يتم تأكيد بريدك الإلكتروني بعد.</p>
                    <button form="send-verification" class="text-link" type="submit">
                        إعادة إرسال رسالة التأكيد
                        </button>

                    @if (session('status') === 'verification-link-sent')
                        <p class="field-hint">أرسلنا رابط تأكيد جديدًا إلى بريدك الإلكتروني.</p>
                    @endif
                </div>
            @endif
        </div>

        <div class="form-actions">
            <button class="button button-primary" type="submit">حفظ التغييرات</button>
        </div>
    </form>
</section>
