<?php

use App\Http\Controllers\AdvertisementController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InstituteController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\TestController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
// Route::get('/pathway/primary', [PathwayController::class, 'primary'])->name('pathway.primary');
// Route::get('/pathway/junior-secondary', [PathwayController::class, 'juniorSecondary'])->name('pathway.juniorSecondary');
// Route::get('/pathway/senior-secondary', [PathwayController::class, 'seniorSecondary'])->name('pathway.seniorSecondary');
// Route::get('/pathway/gce-olevel', [PathwayController::class, 'gceOlevel'])->name('pathway.gceOlevel');
// Route::get('/pathway/gce-alevel', [PathwayController::class, 'gceAlevel'])->name('pathway.gceAlevel');
// Route::get('/pathway/diploma', [PathwayController::class, 'diploma'])->name('pathway.diploma');
// Route::get('/pathway/bachelor', [PathwayController::class, 'bachelor'])->name('pathway.bachelor');
// Route::get('/pathway/masters', [PathwayController::class, 'masters'])->name('pathway.masters');
// Route::get('/pathway/doctorate', [PathwayController::class, 'doctorate'])->name('pathway.doctorate');


Route::get('/', [HomeController::class, 'homePage'])->name('welcome');
Route::post('/ajax-search', [HomeController::class, 'ajaxSearch'])->name('ajax.search');
Route::get('/pathway', [HomeController::class, 'pathWay'])->name('pathway');
Route::get('/pathway-search/{study_level_id}', [HomeController::class, 'getCourses'])->name('pathway.search');
Route::get('/courses/{category}/{study_level?}/{university?}', [HomeController::class, 'courses'])->name('courses');
Route::get('/institute', [InstituteController::class, 'instituteList'])->name('institute');
Route::get('/institute-courses/{institute_id}', [InstituteController::class, 'instituteCourseList'])->name('institute-courses');
Route::get('/about', function (){
    return view('about');
})->name('about');

Route::get('/contact', function() {
    return view('contact');
})->name('contact');

Route::get('/faq', function() {
    return view('faq');
})->name('faq');

Route::get('/forgot-password', function() {
    return view('forgot');
})->name('forgot-password');

Route::get('/privacy', function() {
    return view('privacy');
})->name('privacy');

Route::get('/terms', function(){
    return view('terms');
})->name('terms');

/**
 * Institute routes
 */
Route::controller(InstituteController::class)->group(function() {
    Route::get('/register', function(){ return view('register'); })->name('register')->middleware('isLogin');
    Route::post('/register/store', 'store')->name('register.store');
    Route::get('/login', function(){ return view('login'); })->name('login')->middleware('isLogin');
    Route::get('/logout', 'signOut')->name('logout');
    Route::post('/login/post', 'instituteLogin')->name('login.post');
    Route::get('/account/profile/reset-password/{account_id}', 'passwordResetPage')->name('reset-password');
    Route::post('/account/profile/reset-password/post/{account_id}', 'resetPassword')->name('reset-password.post');
    Route::get('/account/dashboard', 'dashboard')->name('account.dashboard')->middleware('oauthCheck');
    Route::get('/account/profile/edit/{institute_id}', 'edit')->name('account.edit');
    Route::post('/account/profile/update/{institute_id}', 'update')->name('account.update');
    Route::post('/forgot-password/forgot', 'forgotPassword')->name('change');
});

/**
 * Courses routes
 */
Route::controller(CourseController::class)->group(function(){
    Route::get('/account/course/create', 'courseCreatePage')->name('course.create');
    Route::post('/account/course/store', 'store')->name('course.store');
    Route::get('/account/course/edit/{course_id}', 'edit')->name('course.edit');
    Route::post('/account/course/update/{course_id}', 'update')->name('course.update');
    Route::get('/account/course/manage/delete/{course_id}', 'destroy')->name('course.destory');
    Route::get('/account/course/manage/{institute_id}', 'show')->name('course.manage');
    Route::get('/account/course/read/{course_id}', 'readCourse')->name('course.read');
    Route::get('/courses_in_srilanka/{course_id}', 'read')->name('read');
});

/**
 * Advertisement routes
 */
Route::controller(AdvertisementController::class)->group(function() {
    Route::get('/account/advertisement/create', 'advertisementPage')->name('advertisement.create');
    Route::post('/account/advertisement/store', 'store')->name('advertisement.store');
    Route::get('/account/advertisement/edit/{add_id}', 'edit')->name('advertisement.edit');
    Route::post('/account/advertisement/update/{add_id}', 'update')->name('advertisement.update');
    Route::get('/account/manage/{institute_id}', 'show')->name('advertisement.show');
    Route::get('/account/advertisement/delete/{add_id}', 'destroy')->name('advertisement.destroy');
    Route::get('/account/advertisement/{add_id}', 'readAdvertisement')->name('advertisement.read');
});

/**
 * Payment routes
 */
Route::controller(PaymentController::class)->group(function() {
    Route::get('/account/payment/create/{add_id}', 'paymentPage')->name('payment.create');
    Route::post('/account/payment/store', 'store')->name('payment.store');
});

/**
 * Message routes
 */
Route::controller(MessageController::class)->group(function() {
    Route::get('/account/message/create/{institute_id}/{course_id}', 'messagePage')->name('message.create');
    Route::post('/account/message/store', 'store')->name('message.store');
    Route::get('/account/message/manage/{institute_id}', 'show')->name('message.show');
    Route::get('/account/message/delete/{message_id}', 'destroy')->name('message.destroy');
    Route::post('/account/manage/mark-as-read/{message_id}', 'markAsRead')->name('message.mark-as-read');
});
