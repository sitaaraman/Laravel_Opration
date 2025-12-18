<?php

use Illuminate\Support\Facades\Route;
use App\Mail\WelcomeMail;
use App\Mail\OtpMail;

use App\Http\Controllers\UserController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\MailController;


use App\Http\Middleware\loginAuth;

Route::get('/', [UserController::class, 'index'])->name('user.index')->middleware(loginAuth::class);
Route::get('/signup', [UserController::class, 'create'])->name('user.create');
Route::post('/signup/store', [UserController::class, 'store'])->name('user.store');

Route::get('/verify-otp', [UserController::class, 'verifyForm'])->name('user.verify.form');
Route::post('/verify-otp', [UserController::class, 'verifyOtp'])->name('user.verify.otp');

Route::get('/signup/show/{slug}', [UserController::class, 'show'])->name('user.show');
Route::get('/edit/{slug}', [UserController::class, 'edit'])->name('user.edit');
Route::post('/update/{slug}', [UserController::class, 'update'])->name('user.update');
Route::get('/delete/{slug}', [UserController::class, 'destroy'])->name('user.delete');

Route::get('/login', [LoginController::class, 'loginPage'])->name('user.login')->middleware(loginAuth::class);
Route::post('/login/logincheck', [LoginController::class, 'loginCheck'])->name('user.logincheck');
Route::get('/login/forgotpassword', [LoginController::class, 'forgot'])->name('user.forgot');
Route::post('/login/forgotpassword/password', [LoginController::class, 'newPassword'])->name('user.newpassword');
Route::get('/logout', [LoginController::class, 'logout'])->name('user.logout');


Route::get('/membersignup', [MemberController::class, 'create'])->name('member.create');
Route::post('/membersignup/store', [MemberController::class, 'store'])->name('member.store');


Route::resource('posts', PostController::class);

Route::post('/comment/store/{id}', [CommentController::class, 'store'])->name('postcomment.store');

// Route::resource('courses', CourseController::class);

Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/create', [CourseController::class, 'create'])->name('courses.create');
Route::post('/courses/store', [CourseController::class, 'store'])->name('courses.store');
Route::get('/courses/edit/{id}', [CourseController::class, 'edit'])->name('courses.edit');
Route::post('/courses/update/{id}', [CourseController::class, 'update'])->name('courses.update');
Route::get('/courses/{id}/destroy', [CourseController::class, 'destroy'])->name('courses.delete');
  
Route::get('/student', [StudentController::class, 'index'])->name('student.index');
Route::get('/student/create', [StudentController::class, 'create'])->name('student.create');
Route::post('/student/store', [StudentController::class, 'store'])->name('student.store');
Route::get('/student/{id}/edit', [StudentController::class, 'edit'])->name('student.edit');
Route::post('/student/{id}/update', [StudentController::class, 'update'])->name('student.update');
Route::get('/student/{id}/destroy', [StudentController::class, 'destroy'])->name('student.delete');

Route::get('/emails/{id}/sendmail',[MailController::class, 'sendMail'])->name('user.mail');
