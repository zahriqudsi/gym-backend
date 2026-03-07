<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Controllers
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProfileController;

/* Admin Controllers */

use App\Http\Controllers\Api\Admin\MemberController;
use App\Http\Controllers\Api\Admin\MembershipPlanController;
use App\Http\Controllers\Api\Admin\TrainerController;
use App\Http\Controllers\Api\Admin\TraineeController;
use App\Http\Controllers\Api\Admin\DashboardController;
use App\Http\Controllers\Api\Admin\ReportController;

/* Alias Controllers to avoid name conflict */

use App\Http\Controllers\Api\Admin\ClassController as AdminClassController;
use App\Http\Controllers\Api\Admin\ScheduleController as AdminScheduleController;

use App\Http\Controllers\Api\ClassController as PublicClassController;
use App\Http\Controllers\Api\ScheduleController as PublicScheduleController;

/* Member Controllers */

use App\Http\Controllers\Api\Member\BookingController;
use App\Http\Controllers\Api\Member\MembershipController;
use App\Http\Controllers\Api\Member\AttendanceController;

/* Trainee Controllers */

use App\Http\Controllers\Api\Trainee\WorkoutController;
use App\Http\Controllers\Api\Trainee\ProgressController;
use App\Http\Controllers\Api\Trainee\MessageController;

/* Shared Controllers */

use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\NotificationController;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | AUTH ROUTES
    |--------------------------------------------------------------------------
    */

    Route::post('/auth/login', [AuthController::class, 'login']);
    Route::post('/auth/register', [AuthController::class, 'register']);
    Route::post('/auth/forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('/auth/reset-password', [AuthController::class, 'resetPassword']);

    /*
    |--------------------------------------------------------------------------
    | AUTHENTICATED ROUTES
    |--------------------------------------------------------------------------
    */

    Route::middleware('auth:sanctum')->group(function () {

        Route::post('/auth/logout', [AuthController::class, 'logout']);

        /*
        |--------------------------------------------------------------------------
        | PROFILE
        |--------------------------------------------------------------------------
        */

        Route::get('/profile', [ProfileController::class, 'show']);
        Route::put('/profile', [ProfileController::class, 'update']);
        Route::post('/profile/avatar', [ProfileController::class, 'avatar']);

        /*
        |--------------------------------------------------------------------------
        | ADMIN ROUTES
        |--------------------------------------------------------------------------
        */

        Route::prefix('admin')->middleware('role:admin')->group(function () {

            // Members
            Route::get('members', [MemberController::class, 'index']);
            Route::post('members', [MemberController::class, 'store']);
            Route::get('members/{id}', [MemberController::class, 'show']);
            Route::put('members/{id}', [MemberController::class, 'update']);
            Route::delete('members/{id}', [MemberController::class, 'destroy']);

            // Plans
            Route::get('plans', [MembershipPlanController::class, 'index']);
            Route::post('plans', [MembershipPlanController::class, 'store']);
            Route::get('plans/{id}', [MembershipPlanController::class, 'show']);
            Route::put('plans/{id}', [MembershipPlanController::class, 'update']);
            Route::delete('plans/{id}', [MembershipPlanController::class, 'destroy']);

            // Classes
            Route::get('classes', [AdminClassController::class, 'index']);
            Route::post('classes', [AdminClassController::class, 'store']);
            Route::get('classes/{id}', [AdminClassController::class, 'show']);

            // Schedules
            Route::post('schedules', [AdminScheduleController::class, 'store']);
            Route::put('schedules/{id}', [AdminScheduleController::class, 'update']);
            Route::delete('schedules/{id}', [AdminScheduleController::class, 'destroy']);

            // Trainers
            Route::get('trainers', [TrainerController::class, 'index']);
            Route::post('trainers', [TrainerController::class, 'store']);

            // Trainees
            Route::get('trainees', [TraineeController::class, 'index']);
            Route::post('trainees', [TraineeController::class, 'store']);
            Route::put('trainees/{id}/assign', [TraineeController::class, 'assign']);

            // Dashboard
            Route::get('dashboard', [DashboardController::class, 'index']);

            // Reports
            Route::get('reports/revenue', [ReportController::class, 'revenue']);
            Route::get('reports/attendance', [ReportController::class, 'attendance']);

        });

        /*
        |--------------------------------------------------------------------------
        | MEMBER ROUTES
        |--------------------------------------------------------------------------
        */

        Route::prefix('member')->middleware('role:member')->group(function () {

            Route::get('membership', [MembershipController::class, 'show']);

            Route::post('membership/renew', [MembershipController::class, 'renew']);

            Route::post('membership/freeze', [MembershipController::class, 'freeze']);

            Route::get('bookings', [BookingController::class, 'index']);

            Route::post('bookings', [BookingController::class, 'store']);

            Route::delete('bookings/{id}', [BookingController::class, 'destroy']);

            Route::get('attendance', [AttendanceController::class, 'index']);

            Route::post('attendance/checkin', [AttendanceController::class, 'checkin']);

        });

        /*
        |--------------------------------------------------------------------------
        | TRAINEE ROUTES
        |--------------------------------------------------------------------------
        */

        Route::prefix('trainee')->middleware('role:trainee')->group(function () {

            Route::get('programs', [WorkoutController::class, 'index']);

            Route::get('programs/{id}', [WorkoutController::class, 'show']);

            Route::post('logs', [WorkoutController::class, 'log']);

            Route::get('progress', [ProgressController::class, 'index']);

            Route::get('messages', [MessageController::class, 'index']);

            Route::post('messages', [MessageController::class, 'store']);

        });

        /*
        |--------------------------------------------------------------------------
        | PAYMENTS
        |--------------------------------------------------------------------------
        */

        Route::post('/payments/initiate', [PaymentController::class, 'initiate']);

        Route::get('/payments/history', [PaymentController::class, 'history']);

        /*
        |--------------------------------------------------------------------------
        | NOTIFICATIONS
        |--------------------------------------------------------------------------
        */

        Route::get('/notifications', [NotificationController::class, 'index']);

        Route::post('/notifications/read', [NotificationController::class, 'read']);

    });

    /*
    |--------------------------------------------------------------------------
    | PUBLIC ROUTES (NO AUTH REQUIRED)
    |--------------------------------------------------------------------------
    */

    Route::get('/classes', [PublicClassController::class, 'index']);

    Route::get('/schedules', [PublicScheduleController::class, 'index']);

});