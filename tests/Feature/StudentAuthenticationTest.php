<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class StudentAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    private function createStudentUser(array $overrides = []): User
    {
        $user = User::factory()->create(array_merge([
            'name' => 'Test Student',
            'email' => 'student@example.com',
            'password' => 'password',
            'role' => UserRole::Student,
            'is_active' => true,
            'must_change_password' => false,
        ], $overrides));

        $programId = DB::table('programs')->insertGetId([
            'code' => 'TEST-BSC',
            'name' => 'Test Program',
            'degree_level' => 'bachelor',
            'duration_years' => 4,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Student::create([
            'user_id' => $user->id,
            'program_id' => $programId,
            'student_number' => 'STU-2026-001',
            'email' => $user->email,
            'date_of_birth' => '2000-01-01',
            'gender' => 'male',
            'enrollment_date' => '2026-01-01',
            'status' => 'active',
        ]);

        return $user;
    }

    public function test_staff_can_login_using_email(): void
    {
        $user = User::factory()->create([
            'role' => UserRole::Admin,
            'is_active' => true,
            'password' => 'password',
        ]);

        $this->post(route('login.attempt'), [
            'login' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_student_can_login_using_student_number(): void
    {
        $user = $this->createStudentUser();

        $this->post(route('login.attempt'), [
            'login' => 'STU-2026-001',
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_student_cannot_login_using_email(): void
    {
        $this->createStudentUser();

        $this->post(route('login.attempt'), [
            'login' => 'student@example.com',
            'password' => 'password',
        ])->assertSessionHasErrors('login');

        $this->assertGuest();
    }

    public function test_student_with_temporary_password_is_redirected_to_change_password(): void
    {
        $user = $this->createStudentUser([
            'must_change_password' => true,
        ]);

        $this->post(route('login.attempt'), [
            'login' => 'STU-2026-001',
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);

        $this->get(route('dashboard'))
            ->assertRedirect(route('student.password.edit'));

        $this->get(route('student.password.edit'))
            ->assertOk();
    }

    public function test_student_can_change_temporary_password_without_current_password(): void
    {
        $user = $this->createStudentUser([
            'must_change_password' => true,
        ]);

        $this->post(route('login.attempt'), [
            'login' => 'STU-2026-001',
            'password' => 'password',
        ]);

        $this->patch(route('student.password.update'), [
            'password' => 'NewPassword123',
            'password_confirmation' => 'NewPassword123',
        ])->assertRedirect(route('dashboard'));

        $user->refresh();

        $this->assertFalse($user->must_change_password);
        $this->assertTrue(Hash::check('NewPassword123', $user->password));

        $this->get(route('dashboard'))->assertOk();
    }

    public function test_inactive_staff_account_is_logged_out_and_blocked(): void
    {
        $user = User::factory()->create([
            'role' => UserRole::Admin,
            'is_active' => false,
            'password' => 'password',
        ]);

        $this->post(route('login.attempt'), [
            'login' => $user->email,
            'password' => 'password',
        ]);

        $this->get(route('dashboard'))
            ->assertRedirect('/login')
            ->assertSessionHasErrors('login');

        $this->assertGuest();
    }

    public function test_login_rate_limit_is_enforced(): void
    {
        RateLimiter::clear('login-identifier:rate-test@example.com');
        RateLimiter::clear('login-ip:127.0.0.1');

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->post(route('login.attempt'), [
                'login' => 'rate-test@example.com',
                'password' => 'wrong-password',
            ])->assertRedirect();
        }

        $this->post(route('login.attempt'), [
            'login' => 'rate-test@example.com',
            'password' => 'wrong-password',
        ])->assertStatus(429);
    }

    public function test_forgot_password_page_remains_available(): void
    {
        $this->get(route('password.request'))->assertOk();
    }

    public function test_first_partial_payment_automatically_creates_active_student_account(): void
    {
        $financeUser = User::factory()->create([
            'role' => UserRole::Finance,
            'is_active' => true,
        ]);

        $programId = DB::table('programs')->insertGetId([
            'code' => 'PAY-TEST',
            'name' => 'Payment Test Program',
            'degree_level' => 'bachelor',
            'duration_years' => 4,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $student = Student::create([
            'user_id' => null,
            'program_id' => $programId,
            'student_number' => 'PAY-2026-001',
            'email' => 'payment.student@example.com',
            'date_of_birth' => '2000-01-01',
            'gender' => 'male',
            'enrollment_date' => '2026-01-01',
            'status' => 'active',
        ]);

        $invoiceId = DB::table('invoices')->insertGetId([
            'student_id' => $student->id,
            'invoice_number' => 'PAY-INV-001',
            'description' => 'Tuition fees',
            'amount' => 1000,
            'discount' => 0,
            'total' => 1000,
            'paid_amount' => 0,
            'status' => 'unpaid',
            'due_date' => '2026-12-31',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($financeUser)->post(route('finance.payments.store'), [
            'invoice_id' => $invoiceId,
            'amount' => 100,
            'payment_date' => '2026-12-08',
            'method' => 'cash',
        ]);

        $student->refresh();

        $this->assertNotNull($student->user_id);

        $studentUser = User::findOrFail($student->user_id);

        $this->assertSame('payment.student@example.com', $studentUser->email);
        $this->assertSame(UserRole::Student, $studentUser->role);
        $this->assertTrue($studentUser->is_active);
        $this->assertTrue($studentUser->must_change_password);
        $this->assertDatabaseHas('payments', [
            'invoice_id' => $invoiceId,
            'amount' => 100,
        ]);
    }
}