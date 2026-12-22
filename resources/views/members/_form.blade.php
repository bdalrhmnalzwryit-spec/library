<div class="form-grid">
    <div class="form-field">
        <label for="name">اسم العضو <span class="required">*</span></label>
        <input id="name" name="name" value="{{ old('name', $member->name ?? '') }}" required maxlength="255" autocomplete="name">
        @error('name') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label for="email">البريد الإلكتروني <span class="required">*</span></label>
        <input id="email" name="email" type="email" value="{{ old('email', $member->email ?? '') }}" required maxlength="255" dir="ltr" autocomplete="email">
        @error('email') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label for="phone">رقم الهاتف</label>
        <input id="phone" name="phone" type="tel" value="{{ old('phone', $member->phone ?? '') }}" maxlength="30" dir="ltr" autocomplete="tel">
        @error('phone') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field form-field-wide">
        <label for="address">العنوان</label>
        <textarea id="address" name="address" rows="3" maxlength="1000" autocomplete="street-address">{{ old('address', $member->address ?? '') }}</textarea>
        @error('address') <span class="field-error">{{ $message }}</span> @enderror
    </div>
</div>

<div class="form-actions">
    <button class="button button-primary" type="submit">
        <x-ui.icon name="check" />
        {{ $submitLabel }}
    </button>
    <a class="button button-quiet" href="{{ route('members.index') }}">إلغاء</a>
</div>
