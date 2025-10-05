<?php

use Illuminate\Support\Facades\Route;
use Laravel\Nightwatch\Http\Middleware\Sample;

/*
|--------------------------------------------------------------------------
| Guest Routes
|--------------------------------------------------------------------------
|
| Routes for the fronted / guests.
|
*/

Route::fallback(fn () => abort(404))->middleware(Sample::rate(0.15));


Route::controller(\App\Http\Controllers\Guest\GuestController::class)->group(function () {

    Route::get('/', 'homepage')->name('homepage');

    Route::get('about', 'about')->name('about');

    Route::get('contact', 'contact')->name('contact');

    Route::post('contact', 'submitContact');

});


Route::controller(\App\Http\Controllers\Guest\TestController::class)->prefix('test')->name('test.')->group(function () {

    Route::get('/', 'playground')->name('playground');

    Route::get('mail', 'testMail')->name('mail');

    Route::get('otp', 'otpForm')->name('otp');

});

// Public feedback routes
Route::controller(\App\Http\Controllers\Guest\PublicFeedbackController::class)->prefix('f')->name('feedback.')->group(function () {
    Route::get('{code}', 'show')->name('show');
    Route::post('{code}', 'store')->name('store');
    Route::get('{code}/thanks', 'thanks')->name('thanks');
});
