<div class="form-grid">
    <div class="form-field">
        <label for="title">عنوان الكتاب <span class="required">*</span></label>
        <input id="title" name="title" value="{{ old('title', $book->title ?? '') }}" required maxlength="255" autocomplete="off">
        @error('title') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label for="author">المؤلف <span class="required">*</span></label>
        <input id="author" name="author" value="{{ old('author', $book->author ?? '') }}" required maxlength="255" autocomplete="off">
        @error('author') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label for="isbn">رقم ISBN <span class="required">*</span></label>
        <input id="isbn" name="isbn" value="{{ old('isbn', $book->isbn ?? '') }}" required maxlength="30" dir="ltr">
        @error('isbn') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label for="category">التصنيف</label>
        <input id="category" name="category" value="{{ old('category', $book->category ?? '') }}" maxlength="255">
        @error('category') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label for="publisher">دار النشر</label>
        <input id="publisher" name="publisher" value="{{ old('publisher', $book->publisher ?? '') }}" maxlength="255">
        @error('publisher') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label for="publish_year">سنة النشر</label>
        <input id="publish_year" name="publish_year" type="number" value="{{ old('publish_year', $book->publish_year ?? '') }}" min="1000" max="{{ now()->year }}">
        @error('publish_year') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label for="copies">إجمالي النسخ <span class="required">*</span></label>
        <input id="copies" name="copies" type="number" value="{{ old('copies', $book->copies ?? 1) }}" min="1" required>
        @error('copies') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-field">
        <label for="available_copies">النسخ المتاحة <span class="required">*</span></label>
        <input id="available_copies" name="available_copies" type="number" value="{{ old('available_copies', isset($book) ? $book->available_copies : old('copies', 1)) }}" min="0" required @readonly(isset($book))>
        <span class="field-hint">{{ isset($book) ? 'يُحدّث العدد تلقائيًا وفق إجمالي النسخ والإعارات النشطة.' : 'يجب ألا يتجاوز العدد إجمالي النسخ.' }}</span>
        @error('available_copies') <span class="field-error">{{ $message }}</span> @enderror
    </div>
</div>

<div class="form-actions">
    <button class="button button-primary" type="submit">{{ $submitLabel }}</button>
    <a class="button button-quiet" href="{{ route('books.index') }}">إلغاء</a>
</div>