<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Laravel Sanctum
//Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//    return $request->user();
//});

Route::get('ping', \App\Http\Controllers\Api\PingController::class)->name('ping');


Route::put('admin/theme', [\App\Http\Controllers\Api\Admin\AdminController::class, 'theme']);

Route::put('user/theme', [\App\Http\Controllers\Api\User\UserController::class, 'theme']);


Route::get('user', [\App\Http\Controllers\Api\UserController::class, 'self']);

// API v1 routes
Route::prefix('v1')->group(function () {
    // Public routes (no auth required)
    Route::post('auth/login', [\App\Http\Controllers\API\V1\AuthController::class, 'login'])
        ->middleware('throttle:5,1'); // 5 attempts per minute

    Route::post('onboarding/start', [\App\Http\Controllers\API\V1\OnboardingController::class, 'start']);
    Route::post('onboarding/upload-proofs', [\App\Http\Controllers\API\V1\OnboardingController::class, 'uploadProofs']);

    Route::get('reviews/operator/{operatorId}', [\App\Http\Controllers\API\V1\ReviewsController::class, 'indexForOperator']);

    // Public Feedback
    Route::get('feedback/categories', [\App\Http\Controllers\API\V1\FeedbackController::class, 'categories']);
    Route::post('feedback/submit', [\App\Http\Controllers\API\V1\FeedbackController::class, 'submit']);

    // Protected routes (auth:sanctum required)
    Route::middleware('auth:sanctum')->group(function () {
        // Authentication routes
        Route::post('auth/logout', [\App\Http\Controllers\API\V1\AuthController::class, 'logout']);
        Route::post('auth/logout-all', [\App\Http\Controllers\API\V1\AuthController::class, 'logoutAll']);
        Route::post('auth/refresh', [\App\Http\Controllers\API\V1\AuthController::class, 'refresh']);
        Route::post('auth/change-pin', [\App\Http\Controllers\API\V1\AuthController::class, 'changePin'])
            ->middleware('throttle:3,1'); // 3 PIN changes per minute
        Route::get('auth/me', [\App\Http\Controllers\API\V1\AuthController::class, 'me']);

        // Operator routes (INNER_OPERATOR|OUTER_OPERATOR)
        Route::middleware('role:INNER_OPERATOR|OUTER_OPERATOR')->group(function () {
            // Plans
            Route::get('plans', [\App\Http\Controllers\API\V1\PlansController::class, 'index']);

            // Vouchers
            Route::post('vouchers/issue', [\App\Http\Controllers\API\V1\VouchersController::class, 'issue']);
            Route::post('vouchers/{code}/activate', [\App\Http\Controllers\API\V1\VouchersController::class, 'activate']);
            Route::post('vouchers/{code}/end', [\App\Http\Controllers\API\V1\VouchersController::class, 'end']);

            // Sessions
            Route::get('sessions/active', [\App\Http\Controllers\API\V1\SessionsController::class, 'active']);

            // Device management
            Route::post('devices/register', [\App\Http\Controllers\API\V1\DevicesController::class, 'register']);
            Route::post('devices/handshake', [\App\Http\Controllers\API\V1\DevicesController::class, 'handshake']);
            Route::get('devices/{id}/policy', [\App\Http\Controllers\API\V1\DevicesController::class, 'policy']);

            // Payments (OUTER operators only)
            Route::middleware('role:OUTER_OPERATOR')->group(function () {
                Route::post('payments/deposit', [\App\Http\Controllers\API\V1\PaymentsController::class, 'deposit']);
            });
        });

        // Device routes (device token auth)
        Route::post('devices/heartbeat', [\App\Http\Controllers\API\V1\DevicesController::class, 'heartbeat']);

        // Admin routes (ADMIN role required)
        Route::middleware('role:ADMIN')->prefix('admin')->group(function () {
            // System management
            Route::apiResource('system-settings', \App\Http\Controllers\API\V1\Admin\SystemSettingsController::class);
            Route::apiResource('lookup-values', \App\Http\Controllers\API\V1\Admin\LookupValuesController::class);
            Route::apiResource('circles', \App\Http\Controllers\API\V1\Admin\CirclesController::class);
            Route::apiResource('device-types', \App\Http\Controllers\API\V1\Admin\DeviceTypesController::class);
            Route::apiResource('feedback-categories', \App\Http\Controllers\API\V1\Admin\FeedbackCategoriesController::class);
            Route::apiResource('revenue-profiles', \App\Http\Controllers\API\V1\Admin\RevenueProfilesController::class);

            // Approvals
            Route::apiResource('payments', \App\Http\Controllers\API\V1\Admin\PaymentsController::class)->only(['index', 'show', 'update']);
            Route::apiResource('onboarding', \App\Http\Controllers\API\V1\Admin\OnboardingController::class)->only(['index', 'show', 'update']);
        });
    });
});
