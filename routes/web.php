<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdmissionsController;
use App\Http\Controllers\ApplicantController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\BursaryController;
use App\Http\Controllers\CmsController;
use App\Http\Controllers\CoordinatorController;
use App\Http\Controllers\ManagementDashboardController;
use App\Http\Controllers\PublicSiteController;
use App\Http\Controllers\SafeguardsAdminController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

// Fallback public storage route for shared hosting / cPanel servers where symlinks are restricted
Route::get('/storage/{path}', function (string $path) {
    $cleanPath = ltrim(str_replace(['..', '\\'], ['', '/'], $path), '/');
    $fullPath = storage_path('app/public/' . $cleanPath);

    if (! is_file($fullPath)) {
        abort(404);
    }

    return response()->file($fullPath, [
        'Cache-Control' => 'public, max-age=604800',
    ]);
})->where('path', '.*')->name('storage.serve');

// =========================================================================
// PUBLIC INSTITUTIONAL WEBSITE
// =========================================================================
Route::get('/', [PublicSiteController::class, 'home'])->name('home');
Route::get('/about', [PublicSiteController::class, 'about'])->name('about');
Route::get('/management', [PublicSiteController::class, 'management'])->name('management');
Route::get('/units/{slug}', [PublicSiteController::class, 'unitShow'])->name('units.show');
Route::get('/programs', [PublicSiteController::class, 'programs'])->name('programs');
Route::get('/media', [PublicSiteController::class, 'media'])->name('media.index');
Route::get('/media/{slug}', [PublicSiteController::class, 'mediaShow'])->name('media.show');
Route::get('/faqs', [PublicSiteController::class, 'faqs'])->name('faqs');
Route::get('/contact', [PublicSiteController::class, 'contact'])->name('contact');
Route::post('/contact', [PublicSiteController::class, 'contactSubmit'])->name('contact.submit');

// Public Safeguards & Grievance Portal
Route::get('/safeguards', [PublicSiteController::class, 'safeguards'])->name('safeguards.index');
Route::post('/safeguards', [PublicSiteController::class, 'safeguardsSubmit'])->name('safeguards.submit');
Route::get('/safeguards/track', [PublicSiteController::class, 'safeguardsTrack'])->name('safeguards.track');

// =========================================================================
// AUTHENTICATION
// =========================================================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// =========================================================================
// AUTHENTICATED PORTAL & ROLE DASHBOARDS
// =========================================================================
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'redirectDashboard'])->name('dashboard');

    // 1. Applicant Dashboard
    Route::prefix('applicant')->name('applicant.')->middleware('role:applicant,student,public')->group(function () {
        Route::get('/dashboard', [ApplicantController::class, 'dashboard'])->name('dashboard');
        Route::get('/apply', [ApplicantController::class, 'create'])->name('apply');
        Route::post('/applications', [ApplicantController::class, 'store'])->name('applications.store');
        Route::get('/applications/{application}', [ApplicantController::class, 'show'])->name('applications.show');
        Route::get('/applications/{application}/edit', [ApplicantController::class, 'edit'])->name('applications.edit');
        Route::put('/applications/{application}', [ApplicantController::class, 'update'])->name('applications.update');
        Route::post('/applications/{application}/documents', [ApplicantController::class, 'uploadDocument'])->name('applications.documents.store');
        Route::post('/invoices/{invoice}/payment-proof', [ApplicantController::class, 'submitPaymentProof'])->name('invoices.proof');
        Route::get('/admission-letter/{application}', [ApplicantController::class, 'admissionLetter'])->name('admission-letter');
    });

    // 2. Enrolled Student / Trainee Dashboard
    Route::prefix('student')->name('student.')->middleware('role:student')->group(function () {
        Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
        Route::post('/courses/register', [StudentController::class, 'registerCourses'])->name('courses.register');
        Route::get('/course-form', [StudentController::class, 'printCourseForm'])->name('course-form');
        Route::get('/certificate', [StudentController::class, 'printCertificate'])->name('certificate');
    });

    // 3. Admissions & Registry Desk
    Route::prefix('admissions')->name('admissions.')->middleware('role:admissions,management')->group(function () {
        Route::get('/dashboard', [AdmissionsController::class, 'dashboard'])->name('dashboard');
        Route::get('/applications/{application}', [AdmissionsController::class, 'show'])->name('applications.show');
        Route::post('/documents/{document}/verify', [AdmissionsController::class, 'verifyDocument'])->name('documents.verify');
        Route::post('/applications/{application}/status', [AdmissionsController::class, 'updateStatus'])->name('applications.status');
    });

    // 4. Unit Coordinator Desk
    Route::prefix('coordinator')->name('coordinator.')->middleware('role:unit_coordinator,management')->group(function () {
        Route::get('/dashboard', [CoordinatorController::class, 'dashboard'])->name('dashboard');
        Route::post('/applications/{application}/recommend', [CoordinatorController::class, 'recommendApplication'])->name('applications.recommend');
        Route::post('/courses', [CoordinatorController::class, 'storeCourse'])->name('courses.store');
        Route::put('/courses/{course}', [CoordinatorController::class, 'updateCourse'])->name('courses.update');
        Route::post('/registrations/{registration}', [CoordinatorController::class, 'updateRegistration'])->name('registrations.update');
    });

    // 5. Bursary & Finance Desk
    Route::prefix('bursary')->name('bursary.')->middleware('role:bursary,management')->group(function () {
        Route::get('/dashboard', [BursaryController::class, 'dashboard'])->name('dashboard');
        Route::post('/invoices/{invoice}/verify', [BursaryController::class, 'verify'])->name('invoices.verify');
        Route::get('/export-csv', [BursaryController::class, 'exportCsv'])->name('export-csv');
    });

    // 6. Safeguards & Grievance Committee Desk
    Route::prefix('safeguards-admin')->name('safeguards.admin.')->middleware('role:safeguards,management')->group(function () {
        Route::get('/dashboard', [SafeguardsAdminController::class, 'dashboard'])->name('dashboard');
        Route::post('/tickets/{ticket}', [SafeguardsAdminController::class, 'update'])->name('tickets.update');
    });

    // 7. Media & CMS Editor
    Route::prefix('cms')->name('cms.')->middleware('role:media_editor,management')->group(function () {
        Route::get('/dashboard', [CmsController::class, 'dashboard'])->name('dashboard');
        Route::post('/posts', [CmsController::class, 'storePost'])->name('posts.store');
        Route::put('/posts/{post}', [CmsController::class, 'updatePost'])->name('posts.update');
        Route::delete('/posts/{post}', [CmsController::class, 'destroyPost'])->name('posts.destroy');
        Route::post('/faqs', [CmsController::class, 'storeFaq'])->name('faqs.store');
        Route::delete('/faqs/{faq}', [CmsController::class, 'destroyFaq'])->name('faqs.destroy');
        Route::post('/leaders', [CmsController::class, 'storeLeader'])->name('leaders.store');
        Route::put('/leaders/{leader}', [CmsController::class, 'updateLeader'])->name('leaders.update');
        Route::post('/metrics', [CmsController::class, 'updateMetrics'])->name('metrics.update');
    });

    // 8. Centre Management Executive Analytics
    Route::get('/management-dashboard', [ManagementDashboardController::class, 'index'])
        ->middleware('role:management')
        ->name('management.dashboard');

    // 9. Super Admin & System Integrity
    Route::prefix('admin')->name('admin.')->middleware('role:super_admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
        Route::post('/users/{user}/toggle', [AdminController::class, 'toggleUser'])->name('users.toggle');
        Route::post('/users/{user}/role', [AdminController::class, 'updateUserRole'])->name('users.role');
        Route::put('/tracks/{track}', [AdminController::class, 'updateTrack'])->name('tracks.update');
        Route::put('/units/{unit}', [AdminController::class, 'updateUnit'])->name('units.update');
        Route::post('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');
        Route::get('/db/backup-sql', [AdminController::class, 'downloadSqlBackup'])->name('db.backup');
        Route::get('/db/export/{table}', [AdminController::class, 'exportTableCsv'])->name('db.export');
    });
});
