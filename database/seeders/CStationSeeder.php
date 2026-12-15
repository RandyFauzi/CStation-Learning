<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\ClassSession;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\LearningResource;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Models\MembershipPlan;
use App\Models\Module;
use App\Models\Program;
use App\Models\Question;
use App\Models\QuestionBank;
use App\Models\QuestionOption;
use App\Models\ScheduleSlot;
use App\Models\SiteSetting;
use App\Models\StudentProfile;
use App\Models\TutorProfile;
use App\Models\User;
use App\Models\Video;
use App\Models\VideoBookmark;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CStationSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Site Settings
        SiteSetting::setValue('whatsapp_business_number', '', 'contact');
        SiteSetting::setValue('bank_transfer_info', 'Silakan lengkapi nomor rekening resmi CStation di Pengaturan Admin.', 'payment');
        SiteSetting::setValue('hero_title', 'Belajar Akuntansi & Pajak Tanpa Bingung.', 'cms');
        SiteSetting::setValue('hero_subtitle', 'Les privat/kelompok bersama tutor praktisi atau belajar mandiri terstruktur dengan video, studi kasus Excel, dan bank soal.', 'cms');

        // 2. Demo Users (Admin, Tutor, Student)
        $admin = User::updateOrCreate(
            ['email' => 'admin@cstation.id'],
            [
                'name' => 'Admin CStation',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'randyfauzi24@gmail.com'],
            [
                'name' => 'Randy Fauzi',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $tutor = User::updateOrCreate(
            ['email' => 'tutor@cstation.id'],
            [
                'name' => 'Raka Pratama, S.Ak., BKP',
                'password' => Hash::make('password'),
                'role' => 'tutor',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        TutorProfile::updateOrCreate(
            ['user_id' => $tutor->id],
            [
                'headline' => 'Senior Accounting & Tax Practitioner',
                'specialization' => 'Akuntansi Keuangan, Perpajakan & Excel Modeling',
                'bio' => 'Berpengalaman membimbing mahasiswa dan staf finance memahami siklus akuntansi dan pelaporan pajak secara praktis.',
            ]
        );

        $student = User::updateOrCreate(
            ['email' => 'alexandra@cstation.id'],
            [
                'name' => 'Alexandra',
                'password' => Hash::make('password'),
                'role' => 'student',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        StudentProfile::updateOrCreate(
            ['user_id' => $student->id],
            [
                'education_level' => 'Mahasiswa / Profesional',
                'institution' => 'Universitas / Perusahaan',
                'learning_goals' => 'Menguasai siklus akuntansi dasar hingga penyusunan laporan keuangan dan rekonsiliasi pajak.',
            ]
        );

        // 3. Official 6 CStation Programs & 54 Meetings Curriculum
        $curriculum = require __DIR__ . '/data/cstation_curriculum.php';

        $akuntansiDasar = null;
        $akuntansiCourse = null;
        $firstLesson = null;
        $secondLesson = null;

        foreach ($curriculum as $pData) {
            $planPrice = $pData['plan_price'];
            $courseTitle = $pData['course_title'];
            $meetings = $pData['meetings'];

            $program = Program::updateOrCreate(
                ['slug' => $pData['slug']],
                [
                    'title' => $pData['title'],
                    'category_label' => $pData['category_label'],
                    'subtitle' => $pData['subtitle'],
                    'description' => $pData['description'],
                    'target_audience' => $pData['target_audience'],
                    'level' => $pData['level'],
                    'delivery_modes' => ['private', 'group', 'self_paced'],
                    'session_count_info' => $pData['session_count_info'],
                    'duration_info' => $pData['duration_info'],
                    'price_display' => $pData['price_display'],
                    'status' => 'published',
                    'sort_order' => $pData['sort_order'],
                ]
            );

            MembershipPlan::updateOrCreate(
                ['slug' => 'membership-' . $program->slug . '-1-bulan'],
                [
                    'program_id' => $program->id,
                    'name' => 'Membership Mandiri ' . $program->title . ' (1 Bulan)',
                    'description' => 'Akses penuh video rekaman, modul PDF, file latihan, dan bank soal untuk program ' . $program->title . ' selama 1 bulan.',
                    'price' => $planPrice,
                    'duration_months' => 1,
                    'is_active' => true,
                ]
            );

            $course = Course::updateOrCreate(
                ['program_id' => $program->id, 'slug' => Str::slug($courseTitle)],
                [
                    'title' => $courseTitle,
                    'description' => $pData['description'],
                    'is_sequential' => true,
                    'status' => 'published',
                    'sort_order' => 1,
                ]
            );

            foreach ($meetings as $idx => $meeting) {
                $order = $idx + 1;
                $materiLines = collect($meeting['materi'])->map(fn ($m) => '• ' . $m)->implode("\n");
                $body = "Materi:\n{$materiLines}\n\nFokus Latihan & Praktik:\n{$meeting['latihan']}\n\nLearning Outcome:\n{$meeting['outcome']}";

                $module = Module::updateOrCreate(
                    ['course_id' => $course->id, 'sort_order' => $order],
                    [
                        'title' => $meeting['title'],
                        'description' => $meeting['outcome'],
                        'is_published' => true,
                    ]
                );

                $lessonSlug = Str::slug($meeting['title']);
                $lesson = Lesson::updateOrCreate(
                    ['module_id' => $module->id, 'slug' => $lessonSlug],
                    [
                        'title' => $meeting['title'],
                        'content_type' => 'video',
                        'article_body' => $body,
                        'duration_seconds' => 900 + ($idx * 120),
                        'sort_order' => 1,
                        'is_free_preview' => $order === 1,
                        'is_published' => true,
                    ]
                );

                Video::updateOrCreate(
                    ['lesson_id' => $lesson->id],
                    [
                        'title' => $lesson->title,
                        'storage_disk' => 'local',
                        'storage_key' => 'videos/demo/' . $program->slug . '/' . $lessonSlug . '.mp4',
                        'mime_type' => 'video/mp4',
                        'duration_seconds' => $lesson->duration_seconds,
                    ]
                );

                if ($program->slug === 'akuntansi-dasar') {
                    if ($order === 1) {
                        $firstLesson = $lesson;
                        LearningResource::updateOrCreate(
                            ['lesson_id' => $lesson->id, 'title' => 'Modul PDF: Persamaan Dasar Akuntansi'],
                            [
                                'file_type' => 'pdf',
                                'storage_disk' => 'local',
                                'storage_key' => 'resources/demo/modul-persamaan-akuntansi.pdf',
                                'file_size_bytes' => 245760,
                            ]
                        );
                    }
                    if ($order === 2) {
                        $secondLesson = $lesson;
                    }
                }
            }

            if ($program->slug === 'akuntansi-dasar') {
                $akuntansiDasar = $program;
                $akuntansiCourse = $course;
            }
        }

        // 4. Active Enrollment & Sessions for Alexandra
        $enrollment = Enrollment::updateOrCreate(
            ['user_id' => $student->id, 'program_id' => $akuntansiDasar->id],
            [
                'course_id' => $akuntansiCourse->id,
                'tutor_id' => $tutor->id,
                'class_type' => 'private',
                'status' => 'active',
                'started_at' => now()->subDays(14),
                'created_by' => $admin->id,
            ]
        );

        ClassSession::updateOrCreate(
            ['enrollment_id' => $enrollment->id, 'title' => 'Sesi 1: Pengenalan Siklus Akuntansi'],
            [
                'tutor_id' => $tutor->id,
                'session_date' => now()->subDays(10)->toDateString(),
                'start_time' => '19:00:00',
                'end_time' => '20:30:00',
                'status' => 'completed',
                'completed_at' => now()->subDays(10),
            ]
        );

        ClassSession::updateOrCreate(
            ['enrollment_id' => $enrollment->id, 'title' => 'Sesi 2: Kelompok Akun, COA & Debit Kredit'],
            [
                'tutor_id' => $tutor->id,
                'session_date' => now()->addDays(2)->toDateString(),
                'start_time' => '19:00:00',
                'end_time' => '20:30:00',
                'status' => 'scheduled',
                'meeting_link' => 'https://meet.google.com/cstation-demo',
            ]
        );

        // 5. Progress & Timestamp Bookmarks for Alexandra
        if ($firstLesson) {
            LessonProgress::updateOrCreate(
                ['user_id' => $student->id, 'lesson_id' => $firstLesson->id],
                [
                    'program_id' => $akuntansiDasar->id,
                    'last_watched_seconds' => $firstLesson->duration_seconds,
                    'total_watched_seconds' => $firstLesson->duration_seconds,
                    'progress_percent' => 100,
                    'is_completed' => true,
                    'completed_at' => now()->subDays(3),
                    'last_watched_at' => now()->subDays(3),
                ]
            );
        }

        if ($secondLesson) {
            LessonProgress::updateOrCreate(
                ['user_id' => $student->id, 'lesson_id' => $secondLesson->id],
                [
                    'program_id' => $akuntansiDasar->id,
                    'last_watched_seconds' => 420,
                    'total_watched_seconds' => 420,
                    'progress_percent' => 45,
                    'is_completed' => false,
                    'last_watched_at' => now()->subHours(2),
                ]
            );

            VideoBookmark::updateOrCreate(
                ['user_id' => $student->id, 'lesson_id' => $secondLesson->id, 'timestamp_seconds' => 135],
                ['title' => 'Pengenalan Chart of Accounts (COA)', 'tag_label' => 'Introduction']
            );
            VideoBookmark::updateOrCreate(
                ['user_id' => $student->id, 'lesson_id' => $secondLesson->id, 'timestamp_seconds' => 420],
                ['title' => 'Aturan Debit vs Kredit & Saldo Normal', 'tag_label' => 'Key Concept']
            );
        }

        // 6. Public WITA Schedule Slots
        ScheduleSlot::updateOrCreate(
            ['day_of_week' => 'Jumat', 'start_time' => '12:00:00'],
            [
                'program_id' => $akuntansiDasar->id,
                'tutor_id' => $tutor->id,
                'end_time' => '13:30:00',
                'timezone' => 'Asia/Makassar',
                'class_mode' => 'private',
                'status' => 'available',
            ]
        );
        ScheduleSlot::updateOrCreate(
            ['day_of_week' => 'Minggu', 'start_time' => '09:00:00'],
            [
                'program_id' => $akuntansiDasar->id,
                'tutor_id' => $tutor->id,
                'end_time' => '10:30:00',
                'timezone' => 'Asia/Makassar',
                'class_mode' => 'private',
                'status' => 'available',
            ]
        );
        ScheduleSlot::updateOrCreate(
            ['day_of_week' => 'Sabtu', 'start_time' => '16:00:00'],
            [
                'program_id' => $akuntansiDasar->id,
                'tutor_id' => $tutor->id,
                'end_time' => '17:30:00',
                'timezone' => 'Asia/Makassar',
                'class_mode' => 'private',
                'status' => 'booked',
            ]
        );

        // 7. Sample Assignment & Question Bank
        Assignment::updateOrCreate(
            ['program_id' => $akuntansiDasar->id, 'title' => 'Latihan 1: Jurnal Umum Perusahaan Jasa'],
            [
                'course_id' => $akuntansiCourse->id,
                'tutor_id' => $tutor->id,
                'instructions' => 'Buatlah jurnal umum dari 5 transaksi awal bulan pada studi kasus terlampir, lalu unggah file Excel atau tulis jawaban ringkas Anda.',
                'answer_type' => 'file_upload',
                'max_score' => 100,
                'due_at' => now()->addDays(7),
                'is_published' => true,
            ]
        );

        $bank = QuestionBank::updateOrCreate(
            ['program_id' => $akuntansiDasar->id, 'title' => 'Tryout Persamaan Akuntansi & Saldo Normal'],
            [
                'topic' => 'Persamaan Dasar Akuntansi',
                'difficulty' => 'easy',
                'is_published' => true,
            ]
        );

        $q1 = Question::updateOrCreate(
            ['question_bank_id' => $bank->id, 'sort_order' => 1],
            [
                'question_type' => 'multiple_choice',
                'question_text' => 'Jika perusahaan membeli perlengkapan secara tunai, maka pengaruhnya pada persamaan akuntansi adalah...',
                'explanation' => 'Kas (aset) berkurang dan Perlengkapan (aset) bertambah dalam jumlah yang sama.',
                'points' => 50,
            ]
        );
        QuestionOption::updateOrCreate(['question_id' => $q1->id, 'sort_order' => 1], ['option_text' => 'Aset bertambah, Aset lain berkurang', 'is_correct' => true]);
        QuestionOption::updateOrCreate(['question_id' => $q1->id, 'sort_order' => 2], ['option_text' => 'Aset bertambah, Utang bertambah', 'is_correct' => false]);
        QuestionOption::updateOrCreate(['question_id' => $q1->id, 'sort_order' => 3], ['option_text' => 'Aset berkurang, Modal berkurang', 'is_correct' => false]);

        Question::updateOrCreate(
            ['question_bank_id' => $bank->id, 'sort_order' => 2],
            [
                'question_type' => 'numeric',
                'question_text' => 'Diketahui total Aset Rp 150.000.000 dan Liabilitas Rp 45.000.000. Berapakah total Ekuitas (dalam angka penuh)?',
                'numeric_answer' => 105000000,
                'numeric_tolerance' => 0,
                'explanation' => 'Ekuitas = Aset - Liabilitas = 150.000.000 - 45.000.000 = 105.000.000.',
                'points' => 50,
            ]
        );
    }
}
