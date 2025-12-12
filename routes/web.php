<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminAccountController;

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', [UserController::class, 'login'])->name('login.post');

Route::get('/register', function () {
    return view('register');
})->name('register');

Route::post('/register', [UserController::class, 'register'])->name('register.post');
Route::post('/logout', [UserController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

// ADMIN HOME
Route::view('/ADMINhome', 'ADMIN.ADMINhome')->name('ADMINhome');

// USER ACCOUNTS LIST
//Route::view('/ADMINua', 'ADMIN.ADMINua')->name('ADMINua');
Route::get('/ADMINua', [AdminAccountController::class, 'showUAPanel'])->name('ADMINua');

// USER ACCOUNTS HOME
Route::view('/ADMINua_home', 'ADMIN.ADMINua_home')->name('ADMINua_home');

// ⭐ SHOW ADD ACCOUNT PAGE + LOAD DATABASE DATA
Route::get('/ADMINua-add', [AdminAccountController::class, 'index'])->name('ADMINua-add');

// ⭐ SAVE NEW ACCOUNT
Route::post('/ADMINua-add', [AdminAccountController::class, 'store'])->name('ADMINua-add.post');

// ROOM ASSIGNMENT
Route::view('/ADMINra', 'ADMIN.ADMINra')->name('ADMINra');

Route::view('/ADMINra-1st', 'ADMIN.ADMINra-1st')->name('ADMINra-1st');
Route::view('/ADMINra-1st-101', 'ADMIN.ADMINra-1st-101')->name('ADMINra-1st-101');
Route::view('/ADMINra-1st-102', 'ADMIN.ADMINra-1st-102')->name('ADMINra-1st-102');
Route::view('/ADMINra-1st-103', 'ADMIN.ADMINra-1st-103')->name('ADMINra-1st-103');
Route::view('/ADMINra-1st-104', 'ADMIN.ADMINra-1st-104')->name('ADMINra-1st-104');
Route::view('/ADMINra-1st-105', 'ADMIN.ADMINra-1st-105')->name('ADMINra-1st-105');
Route::view('/ADMINra-1st-106', 'ADMIN.ADMINra-1st-106')->name('ADMINra-1st-106');
Route::view('/ADMINra-1st-107', 'ADMIN.ADMINra-1st-107')->name('ADMINra-1st-107');
Route::view('/ADMINra-1st-LIBRARY', 'ADMIN.ADMINra-1st-LIBRARY')->name('ADMINra-1st-LIBRARY');
Route::view('/ADMINra-1st-CLINIC', 'ADMIN.ADMINra-1st-CLINIC')->name('ADMINra-1st-CLINIC');

Route::view('/ADMINra-2nd', 'ADMIN.ADMINra-2nd')->name('ADMINra-2nd');
Route::view('/ADMINra-2nd-111', 'ADMIN.ADMINra-2nd-111')->name('ADMINra-2nd-111');
Route::view('/ADMINra-2nd-112', 'ADMIN.ADMINra-2nd-112')->name('ADMINra-2nd-112');
Route::view('/ADMINra-2nd-113', 'ADMIN.ADMINra-2nd-113')->name('ADMINra-2nd-113');
Route::view('/ADMINra-2nd-TK1', 'ADMIN.ADMINra-2nd-TK1')->name('ADMINra-2nd-TK1');
Route::view('/ADMINra-2nd-FR', 'ADMIN.ADMINra-2nd-FR')->name('ADMINra-2nd-FR');
Route::view('/ADMINra-2nd-CAFE', 'ADMIN.ADMINra-2nd-CAFE')->name('ADMINra-2nd-CAFE');
Route::view('/ADMINra-2nd-CK', 'ADMIN.ADMINra-2nd-CK')->name('ADMINra-2nd-CK');
Route::view('/ADMINra-2nd-DK', 'ADMIN.ADMINra-2nd-DK')->name('ADMINra-2nd-DK');

Route::view('/ADMINra-3rd', 'ADMIN.ADMINra-3rd')->name('ADMINra-3rd');
Route::view('/ADMINra-3rd-121', 'ADMIN.ADMINra-3rd-121')->name('ADMINra-3rd-121');
Route::view('/ADMINra-3rd-122', 'ADMIN.ADMINra-3rd-122')->name('ADMINra-3rd-122');
Route::view('/ADMINra-3rd-123', 'ADMIN.ADMINra-3rd-123')->name('ADMINra-3rd-123');
Route::view('/ADMINra-3rd-124', 'ADMIN.ADMINra-3rd-124')->name('ADMINra-3rd-124');
Route::view('/ADMINra-3rd-125', 'ADMIN.ADMINra-3rd-125')->name('ADMINra-3rd-125');
Route::view('/ADMINra-3rd-126', 'ADMIN.ADMINra-3rd-126')->name('ADMINra-3rd-126');
Route::view('/ADMINra-3rd-127', 'ADMIN.ADMINra-3rd-127')->name('ADMINra-3rd-127');
Route::view('/ADMINra-3rd-128', 'ADMIN.ADMINra-3rd-128')->name('ADMINra-3rd-128');
Route::view('/ADMINra-3rd-ITS', 'ADMIN.ADMINra-3rd-ITS')->name('ADMINra-3rd-ITS');

Route::view('/ADMINra-add', 'ADMIN.ADMINra-add')->name('ADMINra-add');
// CLINIC
Route::get('/ADMINclinic', [AdminAccountController::class, 'showClinicPanel'])->name('ADMINclinic');
Route::view('/clinic-home', 'CLINIC.CLINIC_home')->name('clinic-home');
Route::view('/clinic-clinic', 'CLINIC.CLINIC_clinic')->name('clinic-clinic');

/*
|--------------------------------------------------------------------------
| STUDENT ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::view('/student-home', 'STUDENT.STUDENT_home')->name('student-home');
    Route::view('/student-clinic', 'STUDENT.STUDENT_clinic')->name('student-clinic');
    Route::view('/student-lowerground', 'STUDENT.STUDENT_lowerground')->name('student-lowerground');
    Route::view('/student-upperground', 'STUDENT.STUDENT_upperground')->name('student-upperground');
    Route::view('/student-secondfloor', 'STUDENT.STUDENT_secondfloor')->name('student-secondfloor');
    Route::view('/student-room', 'STUDENT.STUDENT_room')->name('student-room');
    Route::get('/student/search', [UserController::class, 'search'])->name('student.search');
    Route::middleware('auth')->get('/student/edit-profile', [UserController::class, 'editProfile'])->name('student-edit-profile');

});


/*
|--------------------------------------------------------------------------
| TEACHER ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::view('/teacher-home', 'TEACHER.TEACHER_home')->name('teacher-home');
    Route::view('/teacher-clinic', 'TEACHER.TEACHER_clinic')->name('teacher-clinic');
    Route::view('/teacher-room', 'TEACHER.TEACHER_room')->name('teacher-room');
    Route::view('/teacher-upperground', 'TEACHER.TEACHER_upperground')->name('teacher-upperground');
    Route::view('/teacher-lowerground', 'TEACHER.TEACHER_lowerground')->name('teacher-lowerground');
    Route::view('/teacher-secondfloor', 'TEACHER.TEACHER_secondfloor')->name('teacher-secondfloor');
    Route::get('/teacher/search', [UserController::class, 'search'])->name('teacher.search');

});


/*
|--------------------------------------------------------------------------
| DEFAULT ROUTE
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('login');
});
