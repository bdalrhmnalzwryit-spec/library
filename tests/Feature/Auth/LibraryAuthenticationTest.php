<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LibraryAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_library_management_routes(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('books.index'))->assertRedirect(route('login'));
        $this->get(route('members.index'))->assertRedirect(route('login'));
        $this->get(route('loans.index'))->assertRedirect(route('login'));
    }

    public function test_authenticated_users_can_access_library_management_routes(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('dashboard'))->assertOk()->assertSee('لوحة التحكم');
        $this->get(route('books.index'))->assertOk();
        $this->get(route('members.index'))->assertOk();
        $this->get(route('loans.index'))->assertOk();
    }

    public function test_login_and_registration_pages_are_arabic_and_registration_is_public(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('lang="ar" dir="rtl"', false)
            ->assertSee('تسجيل الدخول')
            ->assertSee('إنشاء حساب جديد');

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('إنشاء حساب');
    }

    public function test_admin_account_can_be_created_with_the_interactive_command(): void
    {
        $this->artisan('library:user:create')
            ->expectsQuestion('اسم المستخدم', 'مسؤول المكتبة')
            ->expectsQuestion('البريد الإلكتروني', 'ADMIN@example.com')
            ->expectsQuestion('كلمة المرور', 'a-long-secure-password')
            ->expectsQuestion('تأكيد كلمة المرور', 'a-long-secure-password')
            ->expectsOutput('تم إنشاء الحساب بنجاح.')
            ->assertExitCode(0);

        $user = User::where('email', 'admin@example.com')->firstOrFail();
        $this->assertTrue(Hash::check('a-long-secure-password', $user->password));
    }
}
