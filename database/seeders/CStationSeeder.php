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

class CStationSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Site Settings (WITA default, WhatsApp number left empty for owner input)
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

        // 3. Five Core CStation Programs
        $programsData = [
            [
                'title' => 'Akuntansi Dasar',
                'slug' => 'akuntansi-dasar',
                'category_label' => 'Akuntansi',
                'subtitle' => 'Pengenalan siklus akuntansi, jurnal umum, buku besar, hingga laporan keuangan.',
                'description' => 'Program utama untuk pemula dan mahasiswa yang ingin membangun fondasi akuntansi yang kuat dari nol hingga mampu menyusun neraca dan laporan laba rugi.',
                'target_audience' => 'Pemula, Mahasiswa Akuntansi/Manajemen, Pemilik UMKM',
                'level' => 'beginner',
                'delivery_modes' => ['private', 'group', 'self_paced'],
                'session_count_info' => '8 Pertemuan / Modul Mandiri',
                'duration_info' => '4–6 Minggu',
                'price_display' => 'Mulai Rp 149.000/bln',
                'status' => 'published',
                'sort_order' => 1,
                'plan_price' => 149000,
            ],
            [
                'title' => 'Akuntansi Keuangan',
                'slug' => 'akuntansi-keuangan',
                'category_label' => 'Akuntansi',
                'subtitle' => 'Pencatatan transaksi kompleks dan penyusunan laporan keuangan sesuai standar.',
                'description' => 'Membahas pengakuan aset, liabilitas, ekuitas, arus kas, dan penyesuaian laporan keuangan untuk level menengah sesuai kebutuhan peserta.',
                'target_audience' => 'Mahasiswa Tingkat Lanjut, Staf Accounting',
                'level' => 'intermediate',
                'delivery_modes' => ['private', 'group', 'self_paced'],
                'session_count_info' => '10 Pertemuan / Modul Mandiri',
                'duration_info' => '6 Minggu',
                'price_display' => 'Mulai Rp 179.000/bln',
                'status' => 'published',
                'sort_order' => 2,
                'plan_price' => 179000,
            ],
            [
                'title' => 'Pajak Dasar',
                'slug' => 'pajak-dasar',
                'category_label' => 'Perpajakan',
                'subtitle' => 'Konsep dasar perpajakan Indonesia, NPWP, PKP, dan administrasi pajak.',
                'description' => 'Memahami hak dan kewajiban wajib pajak, PPh 21, PPh Final UMKM, PPN dasar, serta pengenalan pelaporan SPT.',
                'target_audience' => 'Pemula Pajak, Mahasiswa, Staf Admin',
                'level' => 'beginner',
                'delivery_modes' => ['private', 'group', 'self_paced'],
                'session_count_info' => '8 Pertemuan / Modul Mandiri',
                'duration_info' => '4 Minggu',
                'price_display' => 'Mulai Rp 159.000/bln',
                'status' => 'published',
                'sort_order' => 3,
                'plan_price' => 159000,
            ],
            [
                'title' => 'Akuntansi Perpajakan',
                'slug' => 'akuntansi-perpajakan',
                'category_label' => 'Perpajakan',
                'subtitle' => 'Penerapan akuntansi dalam transaksi perpajakan dan rekonsiliasi fiskal.',
                'description' => 'Program lanjutan/terapan yang menjembatani laporan keuangan komersial menuju koreksi fiskal positif/negatif dan SPT Tahunan Badan.',
                'target_audience' => 'Staf Finance/Tax, Praktisi Akuntansi',
                'level' => 'advanced',
                'delivery_modes' => ['private', 'self_paced'],
                'session_count_info' => '10 Pertemuan / Modul Mandiri',
                'duration_info' => '6 Minggu',
                'price_display' => 'Mulai Rp 199.000/bln',
                'status' => 'published',
                'sort_order' => 4,
                'plan_price' => 199000,
            ],
            [
                'title' => 'Excel untuk Akuntansi',
                'slug' => 'excel-untuk-akuntansi',
                'category_label' => 'Excel',
                'subtitle' => 'Rumus, pengolahan data, PivotTable, dan otomatisasi rekap laporan.',
                'description' => 'Materi berbasis praktik langsung mengolah data transaksi, VLOOKUP/XLOOKUP, SUMIFS, rekonsiliasi bank, dan template laporan keuangan.',
                'target_audience' => 'Semua Level, Staf Admin/Finance, Mahasiswa',
                'level' => 'all_levels',
                'delivery_modes' => ['private', 'group', 'self_paced'],
                'session_count_info' => '6 Pertemuan / Modul Mandiri',
                'duration_info' => '3 Minggu',
                'price_display' => 'Mulai Rp 129.000/bln',
                'status' => 'published',
                'sort_order' => 5,
                'plan_price' => 129000,
            ],
        ];

        $akuntansiDasar = null;

        foreach ($programsData as $pData) {
            $planPrice = $pData['plan_price'];
            unset($pData['plan_price']);

            $program = Program::updateOrCreate(['slug' => $pData['slug']], $pData);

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

            if ($program->slug === 'akuntansi-dasar') {
                $akuntansiDasar = $program;
            }
        }

        // 4. Curriculum for Akuntansi Dasar
        $course = Course::updateOrCreate(
            ['program_id' => $akuntansiDasar->id, 'slug' => 'siklus-akuntansi-perusahaan-jasa'],
            [
                'title' => 'Siklus Akuntansi Perusahaan Jasa',
                'description' => 'Kurikulum lengkap dari persamaan dasar akuntansi hingga penyusunan laporan keuangan.',
                'is_sequential' => true,
                'status' => 'published',
                'sort_order' => 1,
            ]
        );

        $modulesSpec = [
            [
                'title' => '1. Pengenalan & Persamaan Akuntansi',
                'description' => 'Memahami konsep aset, liabilitas, ekuitas, dan saldo normal akun.',
                'sort_order' => 1,
                'lessons' => [
                    ['title' => 'Konsep Dasar & Persamaan Akuntansi', 'slug' => 'konsep-dasar-persamaan-akuntansi', 'duration' => 765, 'free' => true],
                    ['title' => 'Analisis Transaksi & Saldo Normal', 'slug' => 'analisis-transaksi-saldo-normal', 'duration' => 1475, 'free' => false],
                ],
            ],
            [
                'title' => '2. Jurnal Umum & Buku Besar',
                'description' => 'Mencatat transaksi ke jurnal umum dan memposting ke buku besar.',
                'sort_order' => 2,
                'lessons' => [
                    ['title' => 'Teknik Menjurnal Transaksi Harian', 'slug' => 'teknik-menjurnal-transaksi-harian', 'duration' => 1152, 'free' => false],
                    ['title' => 'Posting Buku Besar & Neraca Saldo', 'slug' => 'posting-buku-besar-neraca-saldo', 'duration' => 1720, 'free' => false],
                ],
            ],
            [
                'title' => '3. Jurnal Penyesuaian (AJP)',
                'description' => 'Penyesuaian beban dibayar di muka, penyusutan, dan akrual.',
                'sort_order' => 3,
                'lessons' => [
                    ['title' => 'Memahami Konsep Akrual & Deferral', 'slug' => 'konsep-akrual-deferral', 'duration' => 1320, 'free' => false],
                ],
            ],
            [
                'title' => '4. Laporan Keuangan & Penutup',
                'description' => 'Menyusun Laporan Laba Rugi, Perubahan Modal, Neraca, dan Jurnal Penutup.',
                'sort_order' => 4,
                'lessons' => [
                    ['title' => 'Menyusun Laporan Keuangan Lengkap', 'slug' => 'menyusun-laporan-keuangan-lengkap', 'duration' => 1890, 'free' => false],
                ],
            ],
        ];

        $firstLesson = null;
        $secondLesson = null;

        foreach ($modulesSpec as $mSpec) {
            $module = Module::updateOrCreate(
                ['course_id' => $course->id, 'title' => $mSpec['title']],
                ['description' => $mSpec['description'], 'sort_order' => $mSpec['sort_order'], 'is_published' => true]
            );

            foreach ($mSpec['lessons'] as $idx => $lSpec) {
                $lesson = Lesson::updateOrCreate(
                    ['module_id' => $module->id, 'slug' => $lSpec['slug']],
                    [
                        'title' => $lSpec['title'],
                        'content_type' => 'video',
                        'article_body' => 'Pelajari materi ' . $lSpec['title'] . ' beserta contoh kasus transaksi akuntansi.',
                        'duration_seconds' => $lSpec['duration'],
                        'sort_order' => $idx + 1,
                        'is_free_preview' => $lSpec['free'],
                        'is_published' => true,
                    ]
                );

                Video::updateOrCreate(
                    ['lesson_id' => $lesson->id],
                    [
                        'title' => $lesson->title,
                        'storage_disk' => 'local',
                        'storage_key' => 'videos/demo/' . $lesson->slug . '.mp4',
                        'mime_type' => 'video/mp4',
                        'duration_seconds' => $lSpec['duration'],
                    ]
                );

                if ($idx === 0 && $mSpec['sort_order'] === 1) {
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

                if ($idx === 1 && $mSpec['sort_order'] === 1) {
                    $secondLesson = $lesson;
                }
            }
        }

        // 5. Active Enrollment & Sessions for Alexandra
        $enrollment = Enrollment::updateOrCreate(
            ['user_id' => $student->id, 'program_id' => $akuntansiDasar->id],
            [
                'course_id' => $course->id,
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
            ['enrollment_id' => $enrollment->id, 'title' => 'Sesi 2: Analisis Transaksi & Jurnal'],
            [
                'tutor_id' => $tutor->id,
                'session_date' => now()->addDays(2)->toDateString(),
                'start_time' => '19:00:00',
                'end_time' => '20:30:00',
                'status' => 'scheduled',
                'meeting_link' => 'https://meet.google.com/cstation-demo',
            ]
        );

        // 6. Progress & Timestamp Bookmarks for Alexandra
        if ($firstLesson) {
            LessonProgress::updateOrCreate(
                ['user_id' => $student->id, 'lesson_id' => $firstLesson->id],
                [
                    'program_id' => $akuntansiDasar->id,
                    'last_watched_seconds' => 765,
                    'total_watched_seconds' => 765,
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
                    'last_watched_seconds' => 522, // 08:42 matching UI reference
                    'total_watched_seconds' => 522,
                    'progress_percent' => 45,
                    'is_completed' => false,
                    'last_watched_at' => now()->subHours(2),
                ]
            );

            VideoBookmark::updateOrCreate(
                ['user_id' => $student->id, 'lesson_id' => $secondLesson->id, 'timestamp_seconds' => 135],
                ['title' => 'Pengenalan Saldo Normal Aset & Beban', 'tag_label' => 'Introduction']
            );
            VideoBookmark::updateOrCreate(
                ['user_id' => $student->id, 'lesson_id' => $secondLesson->id, 'timestamp_seconds' => 522],
                ['title' => 'Aturan Debit vs Kredit Pada Ekuitas', 'tag_label' => 'Key Concept']
            );
        }

        // 7. Public WITA Schedule Slots (matching Brief section 13.3)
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

        // 8. Sample Assignment & Question Bank
        Assignment::updateOrCreate(
            ['program_id' => $akuntansiDasar->id, 'title' => 'Latihan 1: Jurnal Umum Perusahaan Jasa'],
            [
                'course_id' => $course->id,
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

        $q2 = Question::updateOrCreate(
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
