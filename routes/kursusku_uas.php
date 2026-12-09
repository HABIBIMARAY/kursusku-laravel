<?php

/*
|--------------------------------------------------------------------------
| ROUTE TAMBAHAN UAS PROJECT AKHIR 16
|--------------------------------------------------------------------------
| Dipanggil dari routes/web.php dengan satu baris di paling bawah:
|     require __DIR__.'/kursusku_uas.php';
*/

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ParticipantManageController;
use App\Http\Controllers\EnrollmentManageController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AnalyticsController;

// ---------------- ADMIN DAN OPERATOR ----------------
Route::middleware(['auth', 'role:admin,operator'])->group(function () {

    // Participant (CRUD + foto)
    Route::resource('participants', ParticipantManageController::class)
        ->except(['show', 'destroy']);

    // Enrollment: kelola / ubah
    Route::get('/enrollment-manage', [EnrollmentManageController::class, 'index'])
        ->name('enrollments.manage');
    Route::get('/enrollments/{enrollment}/edit', [EnrollmentManageController::class, 'edit'])
        ->name('enrollments.edit');
    Route::put('/enrollments/{enrollment}', [EnrollmentManageController::class, 'update'])
        ->name('enrollments.update');

    // Laporan + Export CSV / PDF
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

    // Analitik
    Route::get('/analytics', [AnalyticsController::class, 'index'])
        ->name('analytics');
});

// ---------------- KHUSUS ADMIN ----------------
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::delete('/participants/{participant}', [ParticipantManageController::class, 'destroy'])
        ->name('participants.destroy');
    Route::delete('/enrollments/{enrollment}', [EnrollmentManageController::class, 'destroy'])
        ->name('enrollments.destroy');

    Route::get('/admin/activity-logs', [AuditLogController::class, 'index'])
        ->name('audit-logs.index');
});
