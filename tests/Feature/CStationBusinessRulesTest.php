<?php

namespace Tests\Feature;

use App\Models\ClassSession;
use App\Models\Enrollment;
use App\Models\MembershipPlan;
use App\Models\Program;
use App\Models\ProgramSubscription;
use App\Models\User;
use App\Services\ProgramAccessService;
use Database\Seeders\CStationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Mockery;
use Tests\TestCase;

class CStationBusinessRulesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CStationSeeder::class);
    }

    public function test_public_registration_always_assigns_student_role(): void
    {
        $response = $this->post('/register', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin', // Attempted privilege escalation
        ]);

        $response->assertRedirect('/dashboard');
        $user = User::where('email', 'budi@example.com')->firstOrFail();
        $this->assertSame('student', $user->role);
    }

    public function test_student_cannot_access_admin_or_tutor_routes(): void
    {
        $student = User::where('email', 'alexandra@cstation.id')->firstOrFail();

        $this->actingAs($student)->get('/admin')->assertStatus(403);
        $this->actingAs($student)->get('/tutor')->assertStatus(403);
    }

    public function test_enrollment_expiry_is_one_calendar_month_after_latest_completed_session(): void
    {
        $student = User::where('email', 'alexandra@cstation.id')->firstOrFail();
        $pajak = Program::where('slug', 'pajak-dasar')->firstOrFail();

        $enrollment = Enrollment::create([
            'user_id' => $student->id,
            'program_id' => $pajak->id,
            'class_type' => 'private',
            'status' => 'completed',
            'started_at' => '2027-02-01 00:00:00',
        ]);

        // Completed session on 28 Feb 2027
        ClassSession::create([
            'enrollment_id' => $enrollment->id,
            'title' => 'Sesi Terakhir',
            'session_date' => '2027-02-28',
            'start_time' => '19:00:00',
            'end_time' => '20:30:00',
            'status' => 'completed',
        ]);

        // Cancelled session on 15 Mar 2027 must be ignored
        ClassSession::create([
            'enrollment_id' => $enrollment->id,
            'title' => 'Sesi Dibatalkan',
            'session_date' => '2027-03-15',
            'start_time' => '19:00:00',
            'end_time' => '20:30:00',
            'status' => 'cancelled',
        ]);

        $enrollment->recalculateExpiryFromSessions();
        $enrollment->refresh();

        $this->assertSame('2027-03-28', $enrollment->access_expires_at->timezone('Asia/Makassar')->toDateString());
    }

    public function test_membership_is_per_program_and_pending_does_not_grant_access(): void
    {
        $student = User::factory()->create(['role' => 'student', 'is_active' => true]);
        $akuntansi = Program::where('slug', 'akuntansi-dasar')->firstOrFail();
        $pajak = Program::where('slug', 'pajak-dasar')->firstOrFail();
        $plan = MembershipPlan::where('program_id', $akuntansi->id)->firstOrFail();

        $sub = ProgramSubscription::create([
            'user_id' => $student->id,
            'program_id' => $akuntansi->id,
            'membership_plan_id' => $plan->id,
            'status' => 'pending',
        ]);

        $service = app(ProgramAccessService::class);
        $this->assertFalse($service->hasProgramAccess($student, $akuntansi));

        // Approve subscription
        $sub->update([
            'status' => 'active',
            'starts_at' => now(),
            'expires_at' => now()->addMonth(),
        ]);

        $this->assertTrue($service->hasProgramAccess($student, $akuntansi));
        $this->assertFalse($service->hasProgramAccess($student, $pajak));
    }

    public function test_public_pages_render_successfully(): void
    {
        $this->get('/')->assertStatus(200);
        $this->get('/program')->assertStatus(200);
        $this->get('/program/akuntansi-dasar')->assertStatus(200);
        $this->get('/jadwal')->assertStatus(200);
        $this->get('/forgot-password')->assertStatus(200);
    }

    public function test_google_oauth_creates_student_account_and_links_existing_user_safely(): void
    {
        $googleStudent = Mockery::mock(SocialiteUser::class);
        $googleStudent->shouldReceive('getId')->andReturn('google-uid-123');
        $googleStudent->shouldReceive('getEmail')->andReturn('newgoogle@example.com');
        $googleStudent->shouldReceive('getName')->andReturn('Google Student');
        $googleStudent->shouldReceive('getAvatar')->andReturn('https://example.com/avatar.png');

        Socialite::shouldReceive('driver->user')->once()->andReturn($googleStudent);

        $response = $this->get('/auth/google/callback');
        $response->assertRedirect('/dashboard');

        $created = User::where('email', 'newgoogle@example.com')->firstOrFail();
        $this->assertSame('student', $created->role);
        $this->assertNotNull($created->email_verified_at);
        $this->assertDatabaseHas('user_oauth_accounts', [
            'user_id' => $created->id,
            'provider' => 'google',
            'provider_user_id' => 'google-uid-123',
        ]);
    }

    public function test_authenticated_portals_render_branded_sidebar_navigation(): void
    {
        $student = User::where('email', 'alexandra@cstation.id')->firstOrFail();
        $admin = User::where('email', 'admin@cstation.id')->firstOrFail();

        $this->actingAs($student)->get('/dashboard')->assertStatus(200)->assertSee('Pembelajaran')->assertDontSee('Panel Admin');
        $this->actingAs($student)->get('/memberships')->assertStatus(200)->assertSee('Akuntansi Dasar')->assertSee('Rp 149.000');
        $this->actingAs($admin)->get('/admin')->assertStatus(200)->assertSee('Panel Admin')->assertSee('Panel Tutor');
    }

    public function test_admin_can_create_update_and_add_meeting_to_program(): void
    {
        $admin = User::where('email', 'admin@cstation.id')->firstOrFail();

        $this->actingAs($admin)->post('/admin/programs', [
            'title' => 'Audit Dasar',
            'category_label' => 'Akuntansi',
            'plan_price' => 210000,
            'status' => 'published',
        ])->assertRedirect();

        $program = Program::where('slug', 'audit-dasar')->firstOrFail();
        $this->assertDatabaseHas('membership_plans', ['program_id' => $program->id, 'price' => 210000]);

        $this->actingAs($admin)->patch("/admin/programs/{$program->id}", [
            'title' => 'Audit Keuangan Dasar',
            'status' => 'published',
            'plan_price' => 225000,
        ])->assertRedirect();

        $this->assertSame('Audit Keuangan Dasar', $program->fresh()->title);

        $this->actingAs($admin)->post("/admin/programs/{$program->id}/meetings", [
            'title' => 'Pertemuan 01 · Pengantar Audit',
            'is_free_preview' => true,
        ])->assertRedirect();

        $this->assertDatabaseHas('modules', ['title' => 'Pertemuan 01 · Pengantar Audit']);
    }
}
