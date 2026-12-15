<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('program_id')->constrained('programs')->cascadeOnDelete();
            $table->foreignId('course_id')->nullable()->constrained('courses')->nullOnDelete();
            $table->foreignId('tutor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('class_type', ['private', 'group'])->default('private');
            $table->enum('status', ['active', 'completed', 'expired', 'revoked'])->default('active');
            $table->timestamp('started_at')->useCurrent();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('access_expires_at')->nullable();
            $table->timestamp('manual_extension_until')->nullable();
            $table->text('extension_reason')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['user_id', 'program_id', 'status'], 'idx_enroll_user_program_status');
            $table->index(['tutor_id', 'status'], 'idx_enroll_tutor_status');
        });

        Schema::create('class_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id')->constrained('enrollments')->cascadeOnDelete();
            $table->foreignId('tutor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title', 191);
            $table->date('session_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->enum('status', ['scheduled', 'completed', 'cancelled', 'rescheduled'])->default('scheduled');
            $table->string('meeting_link', 500)->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['enrollment_id', 'status', 'session_date'], 'idx_sessions_enroll_status_date');
        });

        Schema::create('schedule_slots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->nullable()->constrained('programs')->nullOnDelete();
            $table->foreignId('tutor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('day_of_week', ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu']);
            $table->date('slot_date')->nullable();
            $table->time('start_time');
            $table->time('end_time');
            $table->string('timezone', 50)->default('Asia/Makassar');
            $table->enum('class_mode', ['private', 'group', 'general'])->default('private');
            $table->enum('status', ['available', 'booked', 'closed'])->default('available');
            $table->string('notes', 255)->nullable();
            $table->timestamps();

            $table->index(['status', 'day_of_week', 'start_time'], 'idx_slots_public_query');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedule_slots');
        Schema::dropIfExists('class_sessions');
        Schema::dropIfExists('enrollments');
    }
};
