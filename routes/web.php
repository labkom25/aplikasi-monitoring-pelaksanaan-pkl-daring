<?php

use App\Http\Controllers\Admin\MentorStudentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return redirect(route('student.login'));
    // return view('students.index');
});

Route::group(['as' => 'admin.', 'prefix' => 'admint'], function () {
    Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login'])->name('login');
    Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');

    Route::middleware('auth')->group(function () {
        Route::get('/home', [App\Http\Controllers\Admin\HomeController::class, 'index'])->name('home');

        Route::post('/check-ins/recap', [App\Http\Controllers\Admin\CheckInController::class, 'recap'])->name('check-ins.recap');
        Route::resource('check-ins', App\Http\Controllers\Admin\CheckInController::class)->only([
            'index', 'destroy'
        ]);

        Route::resource('check-outs', App\Http\Controllers\Admin\CheckOutController::class)->only([
            'index', 'destroy'
        ]);

        Route::post('/jurnals/{jurnal}/approve', [App\Http\Controllers\Admin\JurnalController::class, 'approve'])->name('jurnals.approve');
        Route::post('/jurnals/{jurnal}/reject', [App\Http\Controllers\Admin\JurnalController::class, 'reject'])->name('jurnals.reject');
        Route::resource('jurnals', App\Http\Controllers\Admin\JurnalController::class)->only([
            'index', 'show', 'destroy'
        ]);

        Route::middleware('role:Admin')->group(function () {
            Route::resource('class-mains', App\Http\Controllers\Admin\ClassMainController::class)->only([
                'index', 'store', 'update', 'destroy'
            ]);

            Route::resource('majors', App\Http\Controllers\Admin\MajorController::class)->only([
                'index', 'store', 'update', 'destroy'
            ]);

            Route::resource('rombels', App\Http\Controllers\Admin\RombelController::class)->only([
                'index', 'store', 'update', 'destroy'
            ]);

            Route::resource('class-rooms', App\Http\Controllers\Admin\ClassRoomController::class)->only([
                'index', 'store', 'update', 'destroy'
            ]);

            Route::post('/students/import', [App\Http\Controllers\Admin\StudentController::class, 'import'])->name('students.import');
            Route::resource('students', App\Http\Controllers\Admin\StudentController::class)->only([
                'index', 'store', 'update', 'destroy'
            ]);

            Route::post('/field-work-of-practices/import', [App\Http\Controllers\Admin\FieldWorkOfPracticeController::class, 'import'])->name('field-work-of-practices.import');
            Route::resource('field-work-of-practices', App\Http\Controllers\Admin\FieldWorkOfPracticeController::class);

            Route::resource('visitors', App\Http\Controllers\Admin\VisitorController::class)->only([
                'index'
            ]);

            Route::resource('mentors', App\Http\Controllers\Admin\MentorController::class)->only([
               'index', 'store', 'update', 'destroy'
            ]);

            Route::get('/mentor-students', [MentorStudentController::class, 'index'])->name('mentor-students.index');
            Route::post('/mentor-students/assign', [MentorStudentController::class, 'assign'])->name('mentor-students.assign');
            Route::post('/mentor-students/remove', [MentorStudentController::class, 'remove'])->name('mentor-students.remove');
        });
    });
});

Route::group(['middleware' => 'visit', 'as' => 'student.', 'prefix' => 'auth/v1'], function () {
    Route::get('/login', function () {
        return redirect(route('student.login'));
        // return view('students.index');
    })->name('login');

    Route::get('/login', [App\Http\Controllers\Auth\LoginStudentController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [App\Http\Controllers\Auth\LoginStudentController::class, 'login'])->name('login');
    Route::post('/logout', [App\Http\Controllers\Auth\LoginStudentController::class, 'logout'])->name('logout');

    Route::middleware('auth:student')->group(function () {
        Route::get('/home', [App\Http\Controllers\Student\HomeController::class, 'index'])->name('home');

        Route::get('attendances', [App\Http\Controllers\Student\HomeController::class, 'attendances'])->name('attendances');
        Route::get('attendances/export', [App\Http\Controllers\Student\HomeController::class, 'exportPdf'])->name('attendances.export');

        Route::post('check-in', [App\Http\Controllers\Student\CheckInController::class, 'store'])->name('check-in.store');

        Route::post('check-out', [App\Http\Controllers\Student\CheckOutController::class, 'store'])->name('check-out.store');

        Route::post('jurnals/recap', [App\Http\Controllers\Student\JurnalController::class, 'recap'])->name('jurnals.recap');
        Route::resource('jurnals', App\Http\Controllers\Student\JurnalController::class)->only([
            'index', 'create', 'store', 'edit', 'update'
        ]);
    });
});
