<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MemberLoanManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_members_can_be_created_searched_updated_and_deleted(): void
    {
        $memberData = [
            'name' => 'ليلى محمد',
            'email' => 'layla@example.com',
            'phone' => '0501234567',
            'address' => 'الرياض',
        ];

        $this->get(route('members.create'))->assertOk()->assertSee('dir="rtl"', false);
        $this->post(route('members.store'), $memberData)
            ->assertRedirect(route('members.index'))
            ->assertSessionHas('success');

        $member = Member::where('email', $memberData['email'])->firstOrFail();

        $this->get(route('members.index', ['search' => 'ليلى']))
            ->assertOk()
            ->assertSee('layla@example.com');

        $this->get(route('members.edit', $member))->assertOk();
        $this->put(route('members.update', $member), array_merge($memberData, [
            'name' => 'ليلى أحمد',
        ]))->assertRedirect(route('members.index'));

        $this->assertDatabaseHas('members', [
            'id' => $member->id,
            'name' => 'ليلى أحمد',
        ]);

        $this->delete(route('members.destroy', $member))
            ->assertRedirect(route('members.index'));
        $this->assertDatabaseMissing('members', ['id' => $member->id]);
    }

    public function test_member_list_displays_eager_loaded_loan_counts(): void
    {
        $book = $this->createBook();
        $member = $this->createMember();

        Loan::create([
            'book_id' => $book->id,
            'member_id' => $member->id,
            'loan_date' => today()->subDays(3),
            'due_date' => today()->addDays(4),
            'status' => Loan::STATUS_ACTIVE,
        ]);
        Loan::create([
            'book_id' => $book->id,
            'member_id' => $member->id,
            'loan_date' => today()->subDays(10),
            'due_date' => today()->subDays(4),
            'returned_at' => today()->subDays(2),
            'status' => Loan::STATUS_RETURNED,
        ]);

        $this->get(route('members.index'))
            ->assertOk()
            ->assertSee('1 نشطة')
            ->assertViewHas('members', function ($members) use ($member): bool {
                $listedMember = $members->firstWhere('id', $member->id);

                return $listedMember?->loans_count === 2
                    && $listedMember?->active_loans_count === 1;
            });
    }

    public function test_loan_list_can_search_related_records_and_filter_by_status(): void
    {
        $book = $this->createBook();
        $activeMember = $this->createMember();
        $returnedMember = Member::create([
            'name' => 'عضو آخر',
            'email' => 'another@example.com',
            'phone' => '0501111111',
            'address' => 'مكة',
        ]);

        Loan::create([
            'book_id' => $book->id,
            'member_id' => $activeMember->id,
            'loan_date' => today()->subDays(2),
            'due_date' => today()->addDays(5),
            'status' => Loan::STATUS_ACTIVE,
        ]);
        Loan::create([
            'book_id' => $book->id,
            'member_id' => $returnedMember->id,
            'loan_date' => today()->subDays(10),
            'due_date' => today()->subDays(3),
            'returned_at' => today()->subDays(4),
            'status' => Loan::STATUS_RETURNED,
        ]);

        $this->get(route('loans.index', [
            'status' => 'active',
            'search' => 'member@example.com',
        ]))
            ->assertOk()
            ->assertSee('كتاب الاختبار')
            ->assertViewHas('loans', fn ($loans): bool => $loans->total() === 1
                && $loans->first()->member_id === $activeMember->id);

        $this->get(route('loans.index', [
            'status' => 'returned',
            'search' => 'عضو آخر',
        ]))
            ->assertOk()
            ->assertSee('مُعادة')
            ->assertViewHas('loans', fn ($loans): bool => $loans->total() === 1
                && $loans->first()->member_id === $returnedMember->id);
    }

    public function test_loans_update_availability_return_once_and_feed_dashboard_counts(): void
    {
        $book = $this->createBook();
        $member = $this->createMember();
        $loanData = [
            'book_id' => $book->id,
            'member_id' => $member->id,
            'loan_date' => today()->subDays(8)->format('Y-m-d'),
            'due_date' => today()->subDay()->format('Y-m-d'),
        ];

        $this->get(route('loans.create'))->assertOk()->assertSee('تاريخ الاستحقاق');
        $this->post(route('loans.store'), $loanData)
            ->assertRedirect(route('loans.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'available_copies' => 1,
        ]);

        $loan = Loan::firstOrFail();
        $this->assertSame(Loan::STATUS_ACTIVE, $loan->status);
        $this->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('stats', fn (array $stats): bool => $stats['books'] === 1
                && $stats['copies'] === 2
                && $stats['available_copies'] === 1
                && $stats['members'] === 1
                && $stats['active_loans'] === 1
                && $stats['overdue_loans'] === 1);
        $this->get(route('loans.index', ['status' => 'overdue']))
            ->assertOk()
            ->assertSee('متأخرة');

        $this->put(route('books.update', $book), [
            'title' => $book->title,
            'author' => $book->author,
            'isbn' => $book->isbn,
            'category' => $book->category,
            'publisher' => $book->publisher,
            'publish_year' => $book->publish_year,
            'copies' => 3,
            'available_copies' => 1,
        ])->assertRedirect(route('books.index'));
        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'copies' => 3,
            'available_copies' => 2,
        ]);

        $this->delete(route('members.destroy', $member))
            ->assertSessionHas('error');
        $this->delete(route('books.destroy', $book))
            ->assertSessionHas('error');

        $this->post(route('loans.return', $loan))
            ->assertRedirect(route('loans.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'available_copies' => 3,
        ]);
        $this->assertSame(
            today()->format('Y-m-d'),
            $loan->fresh()->returned_at->format('Y-m-d')
        );
        $this->assertSame(Loan::STATUS_RETURNED, $loan->fresh()->status);

        $this->post(route('loans.return', $loan))
            ->assertSessionHasErrors('loan');
        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'available_copies' => 3,
        ]);
    }

    public function test_unavailable_books_and_invalid_member_data_are_rejected(): void
    {
        $member = $this->createMember();
        $book = $this->createBook(0);

        $this->from(route('members.create'))
            ->post(route('members.store'), [
                'name' => 'عضو آخر',
                'email' => $member->email,
            ])
            ->assertRedirect(route('members.create'))
            ->assertSessionHasErrors('email');

        $this->from(route('loans.create'))
            ->post(route('loans.store'), [
                'book_id' => $book->id,
                'member_id' => $member->id,
                'loan_date' => today()->format('Y-m-d'),
                'due_date' => today()->subDay()->format('Y-m-d'),
            ])
            ->assertRedirect(route('loans.create'))
            ->assertSessionHasErrors('due_date');

        $this->post(route('loans.store'), [
            'book_id' => $book->id,
            'member_id' => $member->id,
            'loan_date' => today()->format('Y-m-d'),
            'due_date' => today()->addDays(7)->format('Y-m-d'),
        ])->assertSessionHasErrors('book_id');

        $this->assertDatabaseCount('loans', 0);
    }

    private function createBook(int $availableCopies = 2): Book
    {
        return Book::create([
            'title' => 'كتاب الاختبار',
            'author' => 'مؤلف الاختبار',
            'isbn' => '978-1234567890',
            'copies' => 2,
            'available_copies' => $availableCopies,
        ]);
    }

    private function createMember(): Member
    {
        return Member::create([
            'name' => 'عضو الاختبار',
            'email' => 'member@example.com',
            'phone' => '0500000000',
            'address' => 'جدة',
        ]);
    }
}
