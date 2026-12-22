<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoanHistoryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_member_and_book_histories_show_only_related_loans_and_support_status_filters(): void
    {
        $member = $this->createMember('history-member@example.com');
        $otherMember = $this->createMember('other-member@example.com');
        $book = $this->createBook('سجل الإعارة');
        $otherBook = $this->createBook('كتاب آخر');

        $this->createLoan($book, $member, today()->addDays(3));
        $this->createLoan($book, $member, today()->subDay());
        $this->createLoan($book, $member, today()->subDays(4), Loan::STATUS_RETURNED, today()->subDays(2));
        $this->createLoan($otherBook, $otherMember, today()->addDays(5));

        $this->get(route('members.loans.index', $member))
            ->assertOk()
            ->assertSee('سجل إعارات العضو')
            ->assertSee('سجل الإعارة')
            ->assertViewHas('loans', fn ($loans): bool => $loans->total() === 3);

        $this->get(route('members.loans.index', [$member, 'status' => 'overdue']))
            ->assertOk()
            ->assertViewHas('loans', fn ($loans): bool => $loans->total() === 1);
        $this->get(route('members.loans.index', [$member, 'status' => 'returned']))
            ->assertOk()
            ->assertViewHas('loans', fn ($loans): bool => $loans->total() === 1);
        $this->get(route('members.loans.index', [$member, 'status' => 'active']))
            ->assertOk()
            ->assertViewHas('loans', fn ($loans): bool => $loans->total() === 2);

        $this->get(route('books.loans.index', $book))
            ->assertOk()
            ->assertSee('سجل الكتاب')
            ->assertViewHas('loans', fn ($loans): bool => $loans->total() === 3);
        $this->get(route('books.loans.index', [$otherBook, 'status' => 'active']))
            ->assertOk()
            ->assertViewHas('loans', fn ($loans): bool => $loans->total() === 1);
    }

    public function test_books_and_members_lists_link_to_their_loan_history(): void
    {
        $member = $this->createMember('linked-member@example.com');
        $book = $this->createBook('كتاب مرتبط');

        $this->get(route('members.index'))
            ->assertOk()
            ->assertSee(route('members.loans.index', $member));
        $this->get(route('books.index'))
            ->assertOk()
            ->assertSee(route('books.loans.index', $book));
    }

    private function createMember(string $email): Member
    {
        return Member::create([
            'name' => 'عضو السجل',
            'email' => $email,
        ]);
    }

    private function createBook(string $title): Book
    {
        static $isbn = 9000000000;

        return Book::create([
            'title' => $title,
            'author' => 'مؤلف السجل',
            'isbn' => (string) ++$isbn,
            'copies' => 3,
            'available_copies' => 1,
        ]);
    }

    private function createLoan(
        Book $book,
        Member $member,
        \Illuminate\Support\Carbon $dueDate,
        string $status = Loan::STATUS_ACTIVE,
        ?\Illuminate\Support\Carbon $returnedAt = null,
    ): Loan {
        return Loan::create([
            'book_id' => $book->id,
            'member_id' => $member->id,
            'loan_date' => today()->subWeek(),
            'due_date' => $dueDate,
            'returned_at' => $returnedAt,
            'status' => $status,
        ]);
    }
}
