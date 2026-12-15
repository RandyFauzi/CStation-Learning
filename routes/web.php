<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Student\StudentPortalController;
use App\Http\Controllers\Tutor\TutorDashboardController;
use Illuminate\Support\Facades\Route;

// Public & Marketing Routes (Lumpy-style Landing, Catalog, Schedule WITA)
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/program', [PublicController::class, 'programs'])->name('programs.index');
Route::get('/program/{program:slug}', [PublicController::class, 'showProgram'])->name('programs.show');
Route::get('/jadwal', [PublicController::class, 'schedule'])->name('schedule.public');

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

    Route::get('/auth/google/redirect', [AuthController::class, 'redirectToGoogle'])->name('auth.google.redirect');
    Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Protected Media Routes (Private Hostinger Storage + Access Policy Check)
Route::get('/media/videos/{video}/stream', [MediaController::class, 'streamVideo'])->name('media.video.stream');
Route::get('/media/resources/{resource}/download', [MediaController::class, 'downloadResource'])
    ->middleware('auth')
    ->name('media.resource.download');

// Student Portal Routes (Training Library Style)
Route::middleware(['auth', 'portal.nav'])->group(function () {
    Route::get('/dashboard', [StudentPortalController::class, 'dashboard'])->name('student.dashboard');
    Route::get('/library', [StudentPortalController::class, 'library'])->name('student.library');
    Route::get('/learn/{program:slug}/{lesson:slug}', [StudentPortalController::class, 'learn'])->name('student.learn');

    Route::post('/lessons/{lesson}/progress', [StudentPortalController::class, 'saveProgress'])->name('student.progress.save');
    Route::post('/lessons/{lesson}/bookmarks', [StudentPortalController::class, 'storeBookmark'])->name('student.bookmarks.store');
    Route::delete('/bookmarks/{bookmark}', [StudentPortalController::class, 'deleteBookmark'])->name('student.bookmarks.delete');

    Route::get('/bookmarks', [StudentPortalController::class, 'bookmarks'])->name('student.bookmarks');
    Route::get('/downloads', [StudentPortalController::class, 'downloads'])->name('student.downloads');
    Route::get('/memberships', [StudentPortalController::class, 'memberships'])->name('student.memberships');
    Route::post('/memberships/{plan}/checkout', [StudentPortalController::class, 'submitMembershipCheckout'])->name('student.memberships.checkout');

    Route::get('/assessments', [StudentPortalController::class, 'assessments'])->name('student.assessments');
    Route::post('/assignments/{assignment}/submit', [StudentPortalController::class, 'submitAssignment'])->name('student.assignments.submit');
    Route::post('/question-banks/{questionBank}/attempt', [StudentPortalController::class, 'submitQuizAttempt'])->name('student.quiz.attempt');
});

// Tutor Routes
Route::middleware(['auth', 'portal.nav', 'role:tutor,admin'])->prefix('tutor')->name('tutor.')->group(function () {
    Route::get('/', [TutorDashboardController::class, 'index'])->name('dashboard');
    Route::post('/assignments', [TutorDashboardController::class, 'storeAssignment'])->name('assignments.store');
    Route::patch('/sessions/{session}/status', [TutorDashboardController::class, 'updateSessionStatus'])->name('sessions.status');
    Route::patch('/submissions/{submission}/grade', [TutorDashboardController::class, 'gradeSubmission'])->name('submissions.grade');
});

// Admin Routes
Route::middleware(['auth', 'portal.nav', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::patch('/users/{user}/role', [AdminDashboardController::class, 'updateUserRole'])->name('users.role');
    Route::post('/programs', [AdminDashboardController::class, 'storeProgram'])->name('programs.store');
    Route::patch('/programs/{program}', [AdminDashboardController::class, 'updateProgramStatus'])->name('programs.update');
    Route::delete('/programs/{program}', [AdminDashboardController::class, 'destroyProgram'])->name('programs.destroy');
    Route::post('/programs/{program}/meetings', [AdminDashboardController::class, 'storeMeeting'])->name('programs.meetings.store');
    Route::post('/enrollments', [AdminDashboardController::class, 'storeEnrollment'])->name('enrollments.store');
    Route::patch('/enrollments/{enrollment}/extend', [AdminDashboardController::class, 'extendEnrollment'])->name('enrollments.extend');
    Route::post('/schedule-slots', [AdminDashboardController::class, 'storeScheduleSlot'])->name('slots.store');
    Route::patch('/schedule-slots/{slot}', [AdminDashboardController::class, 'updateScheduleSlotStatus'])->name('slots.update');
    Route::patch('/payments/{transaction}/verify', [AdminDashboardController::class, 'verifyPayment'])->name('payments.verify');
    Route::post('/settings', [AdminDashboardController::class, 'updateSettings'])->name('settings.update');
});
