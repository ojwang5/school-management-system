<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SuperAdmin\DashboardController as SuperAdminDashboardController;
use App\Http\Controllers\SuperAdmin\SchoolController as SuperAdminSchoolController;
use App\Http\Controllers\SuperAdmin\UserController as SuperAdminUserController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Admin\ExamController;
use App\Http\Controllers\Admin\ExamResultController;
use App\Http\Controllers\Admin\FeeStructureController;
use App\Http\Controllers\Admin\FeePaymentController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\ClassLevelController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\AcademicYearController;
use App\Http\Controllers\Admin\TermController;
use App\Http\Controllers\Admin\TimetableController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;

Route::get('/', function () {
    if (auth()->check()) {
        if (auth()->user()->hasRole('super_admin')) {
            return redirect()->route('super-admin.dashboard');
        }
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

// ── Super Admin Hub ──────────────────────────────────────────────────────────
Route::middleware(['auth'])->prefix('hub')->name('super-admin.')->group(function () {
    Route::get('/dashboard', [SuperAdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('schools', SuperAdminSchoolController::class);
    Route::patch('schools/{school}/toggle-status', [SuperAdminSchoolController::class, 'toggleStatus'])->name('schools.toggle-status');
    Route::get('schools/{school}/add-user', [SuperAdminSchoolController::class, 'createUser'])->name('schools.create-user');
    Route::post('schools/{school}/add-user', [SuperAdminSchoolController::class, 'storeUser'])->name('schools.store-user');
    Route::post('schools/{school}/impersonate', [SuperAdminSchoolController::class, 'impersonate'])->name('schools.impersonate');

    Route::get('users', [SuperAdminUserController::class, 'index'])->name('users.index');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::resource('admin/students', StudentController::class)->names('admin.students');
    Route::resource('admin/staff', StaffController::class)->names('admin.staff');

    Route::prefix('admin/attendance')->name('admin.attendance.')->group(function () {
        Route::get('/', [AttendanceController::class, 'index'])->name('index');
        Route::get('/students/mark', [AttendanceController::class, 'markStudents'])->name('mark-students');
        Route::post('/students/store', [AttendanceController::class, 'storeStudentAttendance'])->name('store-students');
        Route::get('/staff/mark', [AttendanceController::class, 'markStaff'])->name('mark-staff');
        Route::post('/staff/store', [AttendanceController::class, 'storeStaffAttendance'])->name('store-staff');
        Route::get('/report', [AttendanceController::class, 'report'])->name('report');
    });

    Route::resource('admin/exams', ExamController::class)->names('admin.exams');

    Route::prefix('admin/exam-results')->name('admin.exam-results.')->group(function () {
        Route::get('/', [ExamResultController::class, 'index'])->name('index');
        Route::get('/create', [ExamResultController::class, 'create'])->name('create');
        Route::post('/', [ExamResultController::class, 'store'])->name('store');
        Route::get('/students-by-class', [ExamResultController::class, 'getStudentsByClass'])->name('students-by-class');
        Route::get('/{student}/{exam}/report-card', [ExamResultController::class, 'reportCard'])->name('report-card');
        Route::delete('/{examResult}', [ExamResultController::class, 'destroy'])->name('destroy');
    });

    Route::resource('admin/fee-structures', FeeStructureController::class)->names('admin.fee-structures');

    Route::prefix('admin/fee-payments')->name('admin.fee-payments.')->group(function () {
        Route::get('/', [FeePaymentController::class, 'index'])->name('index');
        Route::get('/create', [FeePaymentController::class, 'create'])->name('create');
        Route::post('/', [FeePaymentController::class, 'store'])->name('store');
        Route::get('/fee-structure', [FeePaymentController::class, 'getFeeStructure'])->name('get-fee-structure');
        Route::get('/{feePayment}', [FeePaymentController::class, 'show'])->name('show');
        Route::get('/{feePayment}/edit', [FeePaymentController::class, 'edit'])->name('edit');
        Route::put('/{feePayment}', [FeePaymentController::class, 'update'])->name('update');
        Route::delete('/{feePayment}', [FeePaymentController::class, 'destroy'])->name('destroy');
        Route::get('/{feePayment}/receipt', [FeePaymentController::class, 'printReceipt'])->name('receipt');
    });

    Route::resource('admin/announcements', AnnouncementController::class)->names('admin.announcements');

    Route::prefix('admin/classes')->name('admin.classes.')->group(function () {
        Route::get('/', [ClassLevelController::class, 'index'])->name('index');
        Route::get('/create', [ClassLevelController::class, 'create'])->name('create');
        Route::post('/', [ClassLevelController::class, 'store'])->name('store');
        Route::get('/{classLevel}', [ClassLevelController::class, 'show'])->name('show');
        Route::get('/{classLevel}/edit', [ClassLevelController::class, 'edit'])->name('edit');
        Route::put('/{classLevel}', [ClassLevelController::class, 'update'])->name('update');
        Route::delete('/{classLevel}', [ClassLevelController::class, 'destroy'])->name('destroy');
        Route::get('/{classLevel}/assign-subjects', [ClassLevelController::class, 'assignSubjects'])->name('assign-subjects');
        Route::post('/{classLevel}/assign-subjects', [ClassLevelController::class, 'storeSubjects'])->name('store-subjects');
    });

    Route::resource('admin/subjects', SubjectController::class)->names('admin.subjects');
    Route::resource('admin/academic-years', AcademicYearController::class)->names('admin.academic-years');
    Route::resource('admin/terms', TermController::class)->names('admin.terms');
    Route::resource('admin/timetables', TimetableController::class)->names('admin.timetables');

    Route::prefix('admin/reports')->name('admin.reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/financial', [ReportController::class, 'financialReport'])->name('financial');
        Route::get('/attendance', [ReportController::class, 'attendanceReport'])->name('attendance');
        Route::get('/performance', [ReportController::class, 'performanceReport'])->name('performance');
    });

    Route::get('/admin/settings', [SettingController::class, 'index'])->name('admin.settings.index');
    Route::put('/admin/settings', [SettingController::class, 'update'])->name('admin.settings.update');

    Route::resource('admin/users', UserController::class)->names('admin.users');
});

require __DIR__.'/auth.php';

