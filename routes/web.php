<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\VisitorRegistrationController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\EnrollmentManageController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AnalyticsController;

/*
|--------------------------------------------------------------------------
| HALAMAN PUBLIK
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : view('home');
})->name('home');

Route::get('/pendaftaran', function () {
    return view('pendaftaran');
})->name('pendaftaran');

Route::post('/pendaftaran/preview', function (Request $request) {
    $data = $request->validate([
        'nama' => 'required|string|max:100',
        'email' => 'required|email|max:100',
        'kursus' => 'required|in:Web Development,PHP Programming,Laravel Framework',
    ]);

    return view('preview-pendaftaran', compact('data'));
})->name('pendaftaran.preview');

/*
|--------------------------------------------------------------------------
| PENDAFTARAN VISITOR
|--------------------------------------------------------------------------
*/

Route::get('/daftar-kursus', [VisitorRegistrationController::class, 'create'])
    ->name('visitor.register');

Route::post('/daftar-kursus', [VisitorRegistrationController::class, 'store'])
    ->name('visitor.register.store');

/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');
});

/*
|--------------------------------------------------------------------------
| SEMUA PENGGUNA YANG SUDAH LOGIN
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/beranda', [DashboardController::class, 'beranda'])
        ->name('beranda');
});

/*
|--------------------------------------------------------------------------
| ADMIN DAN OPERATOR
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin,operator'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/profile', [DashboardController::class, 'profile'])
        ->name('profile');

    Route::put('/profile', [DashboardController::class, 'updateProfile'])
        ->name('profile.update');

    Route::put('/profile/password', [DashboardController::class, 'updatePassword'])
        ->name('profile.password');

    Route::resource('courses', CourseController::class)
        ->except(['destroy']);

    Route::resource('enrollments', EnrollmentController::class)
        ->only(['index', 'create', 'store']);

    // ---- Participant (CRUD + foto) ----
    Route::resource('participants', ParticipantController::class)
        ->except(['show', 'destroy']);

    // ---- Enrollment: kelola / ubah ----
    Route::get('/enrollment-manage', [EnrollmentManageController::class, 'index'])
        ->name('enrollments.manage');
    Route::get('/enrollments/{enrollment}/edit', [EnrollmentManageController::class, 'edit'])
        ->name('enrollments.edit');
    Route::put('/enrollments/{enrollment}', [EnrollmentManageController::class, 'update'])
        ->name('enrollments.update');

    // ---- Laporan + Export CSV / PDF ----
    Route::redirect('/reports', '/reports/enrollments');
    Route::get('/reports/{type}', [ReportController::class, 'show'])
        ->whereIn('type', ['courses', 'participants', 'enrollments'])
        ->name('reports.show');
    Route::get('/reports/{type}/csv', [ReportController::class, 'csv'])
        ->whereIn('type', ['courses', 'participants', 'enrollments'])
        ->name('reports.csv');
    Route::get('/reports/{type}/pdf', [ReportController::class, 'pdf'])
        ->whereIn('type', ['courses', 'participants', 'enrollments'])
        ->name('reports.pdf');

    // ---- Analitik ----
    Route::get('/analytics', [AnalyticsController::class, 'index'])
        ->name('analytics');
});

/*
|--------------------------------------------------------------------------
| KHUSUS ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->group(function () {

    // Hapus Course hanya Admin
    Route::delete('/courses/{course}', [CourseController::class, 'destroy'])
        ->name('courses.destroy');

    // Hapus Participant & Enrollment hanya Admin
    Route::delete('/participants/{participant}', [ParticipantController::class, 'destroy'])
        ->name('participants.destroy');
    Route::delete('/enrollments/{enrollment}', [EnrollmentManageController::class, 'destroy'])
        ->name('enrollments.destroy');

    // Kelola Akun hanya Admin
    Route::get('/users', [UserManagementController::class, 'index'])
        ->name('users.index');
    Route::delete('/users/{user}', [UserManagementController::class, 'destroy'])
        ->name('users.destroy');

    // Audit Log hanya Admin
    Route::get('/admin/activity-logs', [AuditLogController::class, 'index'])
        ->name('audit-logs.index');
});
