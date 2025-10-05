<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Routes for the Admin.
|
*/

Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'dashboard'])->name('dashboard');

Route::resource('contact_forms', \App\Http\Controllers\Admin\ContactFormController::class)->only(['index', 'show', 'destroy']);


Route::resource('admins', \App\Http\Controllers\Admin\AdminController::class);

Route::resource('users', \App\Http\Controllers\Admin\UserController::class);

Route::resource('settings', \App\Http\Controllers\Admin\SettingController::class)->except(['create', 'store', 'destroy']);

// Core Business Resources
Route::resource('operators', \App\Http\Controllers\Admin\OperatorController::class);
Route::resource('devices', \App\Http\Controllers\Admin\DeviceController::class);
Route::resource('circles', \App\Http\Controllers\Admin\CircleController::class);

// Products & Services
Route::resource('vouchers', \App\Http\Controllers\Admin\VoucherController::class);
Route::resource('plans', \App\Http\Controllers\Admin\PlanController::class);
Route::resource('sessions', \App\Http\Controllers\Admin\SessionController::class);

// Financial
Route::resource('payments', \App\Http\Controllers\Admin\PaymentController::class);
Route::resource('revenue-profiles', \App\Http\Controllers\Admin\RevenueProfileController::class);

// Customer Experience
Route::resource('feedback', \App\Http\Controllers\Admin\FeedbackController::class);
Route::resource('operator-reviews', \App\Http\Controllers\Admin\OperatorReviewController::class);
Route::resource('feedback-categories', \App\Http\Controllers\Admin\FeedbackCategoryController::class);

// Onboarding
Route::resource('onboarding-submissions', \App\Http\Controllers\Admin\OnboardingSubmissionController::class);

// System Management
Route::resource('device-types', \App\Http\Controllers\Admin\DeviceTypeController::class);
Route::resource('circle-settings', \App\Http\Controllers\Admin\CircleSettingController::class);
Route::resource('operator-plan-overrides', \App\Http\Controllers\Admin\OperatorPlanOverrideController::class);
Route::resource('blacklisted-clients', \App\Http\Controllers\Admin\BlacklistedClientController::class);

// Monitoring
Route::resource('heartbeats', \App\Http\Controllers\Admin\HeartbeatController::class);



Route::controller(\App\Http\Controllers\Admin\ProfileController::class)->prefix('profile')->name('profile.')->group(function () {

    Route::get('account', 'account')->name('account');

    Route::put('account', 'updateAccount');

    Route::get('security', 'security')->name('security');

    Route::put('security', 'updateSecurity');

});
