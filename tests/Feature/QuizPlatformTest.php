<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\Settings;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class QuizPlatformTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Settings::create(['key' => 'question_count', 'value' => '2']);
        Settings::create(['key' => 'passing_percentage', 'value' => '50']);
        Settings::create(['key' => 'max_link_uses', 'value' => '2']);

        Storage::fake();
        $sampleQuestions = [
            [
                'id' => 1,
                'q' => 'پایتخت کشور ایران کدام شهر است؟',
                'options' => ['مشهد', 'تهران', 'شیراز', 'اصفهان'],
                'a' => 1,
            ],
            [
                'id' => 2,
                'q' => 'حاصل ضرب ۷ در ۸ کدام است؟',
                'options' => ['۵۴', '۵۶', '۴۹', '۴۸'],
                'a' => 1,
            ],
            [
                'id' => 3,
                'q' => 'کدام گزینه یک زبان برنامه‌نویسی سمت سرور است؟',
                'options' => ['HTML', 'CSS', 'PHP', 'Photoshop'],
                'a' => 2,
            ],
        ];

        Storage::put('questions.json', json_encode($sampleQuestions, JSON_UNESCAPED_UNICODE));
    }

    public function test_role_access_control(): void
    {
        $eduAdmin = User::create([
            'name' => 'ادمین آموزش',
            'username' => 'eduadmin1',
            'email' => 'edu@example.com',
            'password' => Hash::make('12345678'),
            'role' => 'edu_admin',
        ]);

        $this->get('/edu/dashboard')->assertRedirect('/login');
        $this->get('/super/dashboard')->assertRedirect('/login');

        $this->actingAs($eduAdmin)
            ->get('/super/dashboard')
            ->assertStatus(403);
    }

    public function test_superadmin_can_manage_settings_questions_and_admins(): void
    {
        $superAdmin = User::create([
            'name' => 'مدیر کل',
            'username' => 'superadmin',
            'email' => 'super@example.com',
            'password' => Hash::make('123456'),
            'role' => 'super_admin',
        ]);

        $jsonContent = json_encode([
            ['id' => 1, 'q' => 'سوال تستی', 'options' => ['الف', 'ب'], 'a' => 0],
        ], JSON_UNESCAPED_UNICODE);

        $file = UploadedFile::fake()->createWithContent('questions.json', $jsonContent);

        $this->actingAs($superAdmin)
            ->post('/super/questions', ['questions_file' => $file])
            ->assertSessionHasNoErrors();

        Storage::assertExists('questions.json');

        $this->actingAs($superAdmin)
            ->post('/super/settings', [
                'question_count' => 3,
                'passing_percentage' => 70,
                'max_link_uses' => 2,
            ])
            ->assertSessionHasNoErrors();

        $this->actingAs($superAdmin)
            ->post('/super/admins', [
                'name' => 'ادمین جدید',
                'username' => 'new_admin',
                'email' => 'newadmin@example.com',
                'password' => '12345678',
                'password_confirmation' => '12345678',
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('users', [
            'username' => 'new_admin',
            'role' => 'edu_admin',
        ]);
    }

    public function test_edu_admin_can_register_employee_and_prevents_duplicate_national_code(): void
    {
        $eduAdmin = User::create([
            'name' => 'ادمین آموزش',
            'username' => 'eduadmin1',
            'email' => 'edu@example.com',
            'password' => Hash::make('12345678'),
            'role' => 'edu_admin',
        ]);

        $employeeData = [
            'first_name' => 'علی',
            'last_name' => 'صباحی',
            'age' => 24,
            'national_code' => '1870693597',
            'email' => 'ali@gmail.com',
        ];

        $this->actingAs($eduAdmin)
            ->post('/edu/employees', $employeeData)
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('employees', [
            'national_code' => '1870693597',
            'attempts_used' => 0,
            'created_by' => $eduAdmin->id,
        ]);

        $this->actingAs($eduAdmin)
            ->post('/edu/employees', $employeeData)
            ->assertSessionHasErrors('national_code');
    }

    public function test_quiz_verification_fails_with_wrong_identity(): void
    {
        $eduAdmin = User::create([
            'name' => 'ادمین آموزش',
            'username' => 'eduadmin1',
            'email' => 'edu@example.com',
            'password' => Hash::make('12345678'),
            'role' => 'edu_admin',
        ]);

        $employee = Employee::create([
            'created_by' => $eduAdmin->id,
            'first_name' => 'علی',
            'last_name' => 'صباحی',
            'age' => 24,
            'national_code' => '1870693597',
            'email' => 'ali@gmail.com',
            'unique_token' => Str::random(32),
            'attempts_used' => 0,
        ]);

        $this->post("/quiz/{$employee->unique_token}/start", [
            'first_name' => 'علی',
            'last_name' => 'صباحی',
            'age' => 24,
            'national_code' => '0000000000',
            'email' => 'ali@gmail.com',
        ])->assertSessionHasErrors('identity');

        $this->assertEquals(0, $employee->fresh()->attempts_used);
    }

    public function test_complete_employee_quiz_flow_and_grading(): void
    {
        $eduAdmin = User::create([
            'name' => 'ادمین آموزش',
            'username' => 'eduadmin1',
            'email' => 'edu@example.com',
            'password' => Hash::make('12345678'),
            'role' => 'edu_admin',
        ]);

        $employee = Employee::create([
            'created_by' => $eduAdmin->id,
            'first_name' => 'علی',
            'last_name' => 'صباحی',
            'age' => 24,
            'national_code' => '1870693597',
            'email' => 'ali@gmail.com',
            'unique_token' => Str::random(32),
            'attempts_used' => 0,
        ]);

        $this->get("/quiz/{$employee->unique_token}")
            ->assertStatus(200);

        $this->post("/quiz/{$employee->unique_token}/start", [
            'first_name' => 'علی',
            'last_name' => 'صباحی',
            'age' => 24,
            'national_code' => '1870693597',
            'email' => 'ali@gmail.com',
        ])->assertStatus(200);

        $employee->refresh();
        $this->assertEquals(1, $employee->attempts_used);

        $sessionQuestions = session('quiz_questions_' . $employee->id);
        $this->assertCount(2, $sessionQuestions);

        $answers = [];
        foreach ($sessionQuestions as $index => $question) {
            $answers[$index] = $question['a'];
        }

        $this->post("/quiz/{$employee->unique_token}/submit", [
            'answers' => $answers,
        ])->assertStatus(200);

        $employee->refresh();
        $this->assertEquals(100, $employee->score);
        $this->assertTrue((bool) $employee->is_passed);
        $this->assertNotNull($employee->completed_at);
    }

    public function test_employee_cannot_exceed_max_link_uses(): void
    {
        $eduAdmin = User::create([
            'name' => 'ادمین آموزش',
            'username' => 'eduadmin1',
            'email' => 'edu@example.com',
            'password' => Hash::make('12345678'),
            'role' => 'edu_admin',
        ]);

        $employee = Employee::create([
            'created_by' => $eduAdmin->id,
            'first_name' => 'علی',
            'last_name' => 'صباحی',
            'age' => 24,
            'national_code' => '1870693597',
            'email' => 'ali@gmail.com',
            'unique_token' => Str::random(32),
            'attempts_used' => 2,
        ]);

        $this->post("/quiz/{$employee->unique_token}/start", [
            'first_name' => 'علی',
            'last_name' => 'صباحی',
            'age' => 24,
            'national_code' => '1870693597',
            'email' => 'ali@gmail.com',
        ])->assertStatus(200)->assertViewIs('quiz.expired');

        $this->assertEquals(2, $employee->fresh()->attempts_used);
    }
}
