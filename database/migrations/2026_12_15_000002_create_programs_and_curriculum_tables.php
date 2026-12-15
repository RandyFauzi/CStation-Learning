<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('title', 191);
            $table->string('slug', 210)->unique();
            $table->string('category_label', 80)->default('Akuntansi');
            $table->string('subtitle', 255)->nullable();
            $table->longText('description')->nullable();
            $table->string('target_audience', 255)->nullable();
            $table->enum('level', ['beginner', 'intermediate', 'advanced', 'all_levels'])->default('all_levels');
            $table->json('delivery_modes')->nullable(); // ["private", "group", "self_paced"]
            $table->string('cover_url', 500)->nullable();
            $table->string('session_count_info', 100)->nullable();
            $table->string('duration_info', 100)->nullable();
            $table->string('price_display', 120)->nullable(); // "Hubungi Admin" or formatted price
            $table->text('prerequisites')->nullable();
            $table->enum('status', ['draft', 'published', 'coming_soon', 'archived'])->default('draft');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'sort_order'], 'idx_programs_status_order');
        });

        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained('programs')->cascadeOnDelete();
            $table->string('title', 191);
            $table->string('slug', 210);
            $table->longText('description')->nullable();
            $table->string('thumbnail_url', 500)->nullable();
            $table->boolean('is_sequential')->default(true);
            $table->enum('status', ['draft', 'published', 'archived'])->default('published');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['program_id', 'slug'], 'uq_courses_program_slug');
            $table->index(['program_id', 'status', 'sort_order'], 'idx_courses_program_order');
        });

        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->string('title', 191);
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['course_id', 'sort_order'], 'idx_modules_course_order');
        });

        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_id')->constrained('modules')->cascadeOnDelete();
            $table->string('title', 191);
            $table->string('slug', 210);
            $table->enum('content_type', ['video', 'article', 'quiz'])->default('video');
            $table->longText('article_body')->nullable();
            $table->unsignedInteger('duration_seconds')->default(0);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_free_preview')->default(false);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['module_id', 'slug'], 'uq_lessons_module_slug');
            $table->index(['module_id', 'sort_order'], 'idx_lessons_module_order');
        });

        Schema::create('videos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lesson_id')->constrained('lessons')->cascadeOnDelete();
            $table->string('title', 191);
            $table->string('storage_disk', 50)->default('local');
            $table->string('storage_key', 500);
            $table->string('mime_type', 100)->default('video/mp4');
            $table->unsignedInteger('duration_seconds')->default(0);
            $table->unsignedBigInteger('file_size_bytes')->default(0);
            $table->timestamps();

            $table->index('lesson_id', 'idx_videos_lesson');
        });

        Schema::create('learning_resources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lesson_id')->constrained('lessons')->cascadeOnDelete();
            $table->string('title', 191);
            $table->enum('file_type', ['pdf', 'excel', 'doc', 'zip', 'other'])->default('pdf');
            $table->string('storage_disk', 50)->default('local');
            $table->string('storage_key', 500);
            $table->unsignedBigInteger('file_size_bytes')->default(0);
            $table->unsignedInteger('download_count')->default(0);
            $table->timestamps();

            $table->index('lesson_id', 'idx_resources_lesson');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('learning_resources');
        Schema::dropIfExists('videos');
        Schema::dropIfExists('lessons');
        Schema::dropIfExists('modules');
        Schema::dropIfExists('courses');
        Schema::dropIfExists('programs');
    }
};
