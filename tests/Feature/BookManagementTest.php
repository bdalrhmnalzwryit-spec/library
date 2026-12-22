<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_a_book_can_be_created_updated_and_deleted(): void
    {
        $this->get(route('books.create'))
            ->assertOk()
            ->assertSee('dir="rtl"', false)
            ->assertSee('عنوان الكتاب');

        $bookData = [
            'title' => 'مقدمة في البرمجة',
            'author' => 'أحمد علي',
            'isbn' => '978-0000000001',
            'category' => 'تقنية',
            'publisher' => 'دار المعرفة',
            'publish_year' => 2020,
            'copies' => 4,
            'available_copies' => 4,
        ];

        $this->post(route('books.store'), $bookData)
            ->assertRedirect(route('books.index'))
            ->assertSessionHas('success');

        $book = Book::where('isbn', $bookData['isbn'])->firstOrFail();
        $this->assertSame(4, $book->available_copies);

        $this->get(route('books.edit', $book))
            ->assertOk()
            ->assertSee('مقدمة في البرمجة');

        $this->put(route('books.update', $book), array_merge($bookData, [
            'title' => 'مقدمة البرمجة الحديثة',
        ]))->assertRedirect(route('books.index'));

        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'title' => 'مقدمة البرمجة الحديثة',
        ]);

        $this->delete(route('books.destroy', $book))
            ->assertRedirect(route('books.index'));

        $this->assertDatabaseMissing('books', ['id' => $book->id]);
    }

    public function test_books_can_be_searched_and_invalid_copy_counts_are_rejected(): void
    {
        Book::create([
            'title' => 'قواعد البيانات',
            'author' => 'سارة حسن',
            'isbn' => '978-0000000002',
            'category' => 'تقنية',
            'copies' => 2,
            'available_copies' => 1,
        ]);
        Book::create([
            'title' => 'الفيزياء',
            'author' => 'محمود سالم',
            'isbn' => '978-0000000003',
            'category' => 'علوم',
            'copies' => 1,
            'available_copies' => 1,
        ]);

        $this->get(route('books.index', ['search' => 'قواعد']))
            ->assertOk()
            ->assertSee('قواعد البيانات')
            ->assertDontSee('الفيزياء');

        $this->get(route('books.index', ['category' => 'تقنية']))
            ->assertOk()
            ->assertSee('قواعد البيانات')
            ->assertDontSee('الفيزياء');

        $this->from(route('books.create'))
            ->post(route('books.store'), [
                'title' => 'كتاب غير صالح',
                'author' => 'مؤلف',
                'isbn' => '978-0000000004',
                'copies' => 1,
                'available_copies' => 2,
            ])
            ->assertRedirect(route('books.create'))
            ->assertSessionHasErrors('available_copies');
    }
}
