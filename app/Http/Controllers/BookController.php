<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $searchValue = $request->query('search', '');
        $categoryValue = $request->query('category', '');
        $search = is_string($searchValue) ? trim($searchValue) : '';
        $category = is_string($categoryValue) ? trim($categoryValue) : '';
        $categories = Book::query()
            ->whereNotNull('category')
            ->where('category', '<>', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $books = Book::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('author', 'like', "%{$search}%")
                        ->orWhere('isbn', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%")
                        ->orWhere('publisher', 'like', "%{$search}%");
                });
            })
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('books.index', compact('books', 'categories', 'category', 'search'));
    }

    public function create()
    {
        return view('books.create');
    }

    public function store(Request $request)
    {
        Book::create($this->validatedBook($request));

        return redirect()
            ->route('books.index')
            ->with('success', 'تمت إضافة الكتاب بنجاح.');
    }

    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $data = $this->validatedBook($request, $book);
        $activeLoans = $book->loans()->active()->count();

        if ($data['copies'] < $activeLoans) {
            throw ValidationException::withMessages([
                'copies' => 'لا يمكن أن يقل إجمالي النسخ عن عدد الإعارات النشطة.',
            ]);
        }

        $data['available_copies'] = $data['copies'] - $activeLoans;
        $book->update($data);

        return redirect()
            ->route('books.index')
            ->with('success', 'تم تحديث بيانات الكتاب بنجاح.');
    }

    public function destroy(Book $book)
    {
        if ($book->loans()->exists()) {
            return back()->with('error', 'لا يمكن حذف كتاب له سجل إعارات.');
        }

        $book->delete();

        return redirect()
            ->route('books.index')
            ->with('success', 'تم حذف الكتاب بنجاح.');
    }

    private function validatedBook(Request $request, ?Book $book = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'isbn' => ['required', 'string', 'max:30', Rule::unique('books', 'isbn')->ignore($book)],
            'category' => ['nullable', 'string', 'max:255'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'publish_year' => ['nullable', 'integer', 'min:1000', 'max:'.now()->year],
            'copies' => ['required', 'integer', 'min:1'],
            'available_copies' => ['required', 'integer', 'min:0', 'lte:copies'],
        ], [
            'required' => 'حقل :attribute مطلوب.',
            'string' => 'يجب أن يكون :attribute نصًا.',
            'integer' => 'يجب أن يكون :attribute رقمًا صحيحًا.',
            'max' => 'يجب ألا يتجاوز :attribute :max.',
            'min' => 'يجب ألا يقل :attribute عن :min.',
            'lte' => 'لا يمكن أن يتجاوز عدد النسخ المتاحة إجمالي النسخ.',
            'unique' => 'رقم ISBN مستخدم لكتاب آخر.',
        ], [
            'title' => 'عنوان الكتاب',
            'author' => 'اسم المؤلف',
            'isbn' => 'رقم ISBN',
            'category' => 'التصنيف',
            'publisher' => 'دار النشر',
            'publish_year' => 'سنة النشر',
            'copies' => 'إجمالي النسخ',
            'available_copies' => 'النسخ المتاحة',
        ]);
    }
}
