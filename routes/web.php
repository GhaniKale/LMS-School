<?php

use App\Http\Controllers\Admin\AcademicYearController as AdminAcademicYearController;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\CourseModuleController as AdminCourseModuleController;
use App\Http\Controllers\Admin\CourseQuizController as AdminCourseQuizController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\GradeController as AdminGradeController;
use App\Http\Controllers\Admin\SchoolClassController as AdminSchoolClassController;
use App\Http\Controllers\Admin\SubjectController as AdminSubjectController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Guru\CourseController as GuruCourseController;
use App\Http\Controllers\Guru\CourseModuleController as GuruCourseModuleController;
use App\Http\Controllers\Guru\CourseQuizController as GuruCourseQuizController;
use App\Http\Controllers\Guru\DashboardController as GuruDashboardController;
use App\Http\Controllers\Guru\GradeController as GuruGradeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Siswa\CourseController as SiswaCourseController;
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboardController;
use App\Http\Controllers\Siswa\GradeController as SiswaGradeController;
use App\Http\Controllers\Siswa\ModuleController as SiswaModuleController;
use App\Http\Controllers\Siswa\QuizController as SiswaQuizController;
use App\Http\Controllers\Siswa\ReportController as SiswaReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    $role = request()->user()?->role;

    return match ($role) {
        'admin' => redirect()->route('admin.dashboard'),
        'guru' => redirect()->route('guru.dashboard'),
        'siswa' => redirect()->route('siswa.dashboard'),
        default => redirect()->route('login'),
    };
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');
        Route::resource('users', AdminUserController::class)->except('show');
        Route::resource('academic-years', AdminAcademicYearController::class)->except('show');
        Route::resource('classes', AdminSchoolClassController::class)->except('show');
        Route::resource('subjects', AdminSubjectController::class)->except('show');
        Route::resource('courses', AdminCourseController::class)->except('show');
        Route::get('grades', [AdminGradeController::class, 'index'])->name('grades.index');

        Route::prefix('courses/{course}')->name('courses.')->group(function () {
            Route::resource('modules', AdminCourseModuleController::class)->except('show');
            Route::resource('quizzes', AdminCourseQuizController::class)->except('show');
            Route::post('quizzes/{quiz}/questions', [AdminCourseQuizController::class, 'storeQuestion'])
                ->name('quizzes.questions.store');
            Route::delete('quizzes/{quiz}/questions/{question}', [AdminCourseQuizController::class, 'destroyQuestion'])
                ->name('quizzes.questions.destroy');
            Route::post('quizzes/{quiz}/questions/{question}/options', [AdminCourseQuizController::class, 'storeOption'])
                ->name('quizzes.options.store');
            Route::delete('quizzes/{quiz}/questions/{question}/options/{option}', [AdminCourseQuizController::class, 'destroyOption'])
                ->name('quizzes.options.destroy');
        });
    });

Route::middleware(['auth', 'role:guru'])
    ->prefix('guru')
    ->name('guru.')
    ->group(function () {
        Route::get('/dashboard', GuruDashboardController::class)->name('dashboard');
        Route::get('courses', [GuruCourseController::class, 'index'])->name('courses.index');
        Route::get('grades', [GuruGradeController::class, 'index'])->name('grades.index');

        Route::prefix('courses/{course}')->name('courses.')->group(function () {
            Route::resource('modules', GuruCourseModuleController::class)->except('show');
            Route::resource('quizzes', GuruCourseQuizController::class)->except('show');
            Route::post('quizzes/{quiz}/questions', [GuruCourseQuizController::class, 'storeQuestion'])
                ->name('quizzes.questions.store');
            Route::delete('quizzes/{quiz}/questions/{question}', [GuruCourseQuizController::class, 'destroyQuestion'])
                ->name('quizzes.questions.destroy');
            Route::post('quizzes/{quiz}/questions/{question}/options', [GuruCourseQuizController::class, 'storeOption'])
                ->name('quizzes.options.store');
            Route::delete('quizzes/{quiz}/questions/{question}/options/{option}', [GuruCourseQuizController::class, 'destroyOption'])
                ->name('quizzes.options.destroy');
            Route::get('grades', [GuruGradeController::class, 'edit'])->name('grades.edit');
            Route::post('grades', [GuruGradeController::class, 'update'])->name('grades.update');
        });
    });

Route::middleware(['auth', 'role:siswa'])
    ->prefix('siswa')
    ->name('siswa.')
    ->group(function () {
        Route::get('/dashboard', SiswaDashboardController::class)->name('dashboard');
        Route::get('courses', [SiswaCourseController::class, 'index'])->name('courses.index');
        Route::get('courses/{course}', [SiswaCourseController::class, 'show'])->name('courses.show');
        Route::get('modules/{module}', [SiswaModuleController::class, 'show'])->name('modules.show');
        Route::get('quizzes/{quiz}/start', [SiswaQuizController::class, 'start'])->name('quizzes.start');
        Route::get('quizzes/{quiz}/attempt/{attempt}', [SiswaQuizController::class, 'attempt'])->name('quizzes.attempt');
        Route::post('quizzes/{quiz}/attempt/{attempt}/answer', [SiswaQuizController::class, 'saveAnswer'])->name('quizzes.answer');
        Route::post('quizzes/{quiz}/submit/{attempt}', [SiswaQuizController::class, 'submit'])->name('quizzes.submit');
        Route::get('quizzes/{quiz}/result/{attempt}', [SiswaQuizController::class, 'result'])->name('quizzes.result');
        Route::get('nilai', [SiswaGradeController::class, 'index'])->name('grades.index');
        Route::get('rapor', [SiswaReportController::class, 'index'])->name('reports.index');
    });

require __DIR__.'/auth.php';
