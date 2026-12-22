<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_dashboard_shows_database_statistics_and_recent_library_activity(): void
    {
        $book = Book::create([
            'title' => 'كتاب لوحة التحكم',
            'author' => 'مؤلف',
            'isbn' => '978-1234567899',
            'copies' => 5,
            'available_copies' => 2,
        ]);
        $member = Member::create([
            'name' => 'عضو لوحة التحكم',
            'email' => 'dashboard-member@example.com',
        ]);
        $loan = Loan::create([
            'book_id' => $book->id,
            'member_id' => $member->id,
            'loan_date' => today()->subDays(5),
            'due_date' => today()->subDay(),
            'status' => Loan::STATUS_ACTIVE,
        ]);

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('كتاب لوحة التحكم')
            ->assertSee('عضو لوحة التحكم')
            ->assertViewHas('stats', fn (array $stats): bool => $stats === [
                'books' => 1,
                'copies' => 5,
                'available_copies' => 2,
                'borrowed_copies' => 3,
                'members' => 1,
                'active_loans' => 1,
                'overdue_loans' => 1,
            ])
            ->assertViewHas('availabilityPercentage', 40)
            ->assertViewHas('recentBooks', fn ($books): bool => $books->contains('id', $book->id))
            ->assertViewHas('recentLoans', fn ($loans): bool => $loans->contains('id', $loan->id));
    }

    public function test_dashboard_empty_state_has_a_zero_availability_percentage(): void
    {
        $this->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('availabilityPercentage', 0)
            ->assertSee('لا توجد كتب بعد')
            ->assertSee('لا توجد إعارات');
    }
}
