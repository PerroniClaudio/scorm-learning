<?php

use App\Http\Controllers\Api\ScormApiController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ScormPackageController;
use App\Http\Controllers\ScormTrackingController;
use App\Http\Controllers\UserCourseEnrollmentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {
    // Course routes
    Route::apiResource('courses', CourseController::class)->names([
        'index' => 'api.courses.index',
        'store' => 'api.courses.store',
        'show' => 'api.courses.show',
        'update' => 'api.courses.update',
        'destroy' => 'api.courses.destroy'
    ]);
    Route::post('courses/{course}/enroll', [CourseController::class, 'enroll'])->name('api.courses.enroll');
    Route::get('enrolled-courses', [CourseController::class, 'enrolled'])->name('api.courses.enrolled');

    // SCORM Package routes
    Route::apiResource('scorm-packages', ScormPackageController::class)->names([
        'index' => 'api.scorm-packages.index',
        'store' => 'api.scorm-packages.store',
        'show' => 'api.scorm-packages.show',
        'update' => 'api.scorm-packages.update',
        'destroy' => 'api.scorm-packages.destroy'
    ]);
    Route::post('scorm-packages/{scormPackage}/launch', [ScormPackageController::class, 'launch'])->name('api.scorm-packages.launch');

    // User Course Enrollment routes
    Route::apiResource('enrollments', UserCourseEnrollmentController::class)->names([
        'index' => 'api.enrollments.index',
        'store' => 'api.enrollments.store',
        'show' => 'api.enrollments.show',
        'update' => 'api.enrollments.update',
        'destroy' => 'api.enrollments.destroy'
    ]);

    // SCORM Tracking routes
    Route::apiResource('scorm-tracking', ScormTrackingController::class)->names([
        'index' => 'api.scorm-tracking.index',
        'store' => 'api.scorm-tracking.store',
        'show' => 'api.scorm-tracking.show',
        'update' => 'api.scorm-tracking.update',
        'destroy' => 'api.scorm-tracking.destroy'
    ]);
});

// SCORM API routes (these might not require auth depending on implementation)
Route::prefix('scorm-api')->name('api.scorm.')->group(function () {
    Route::post('initialize', [ScormApiController::class, 'initialize'])->name('initialize');
    Route::post('get-value', [ScormApiController::class, 'getValue'])->name('getValue');
    Route::post('set-value', [ScormApiController::class, 'setValue'])->name('setValue');
    Route::post('commit', [ScormApiController::class, 'commit'])->name('commit');
    Route::post('terminate', [ScormApiController::class, 'terminate'])->name('terminate');
    Route::get('get-last-error', [ScormApiController::class, 'getLastError'])->name('getLastError');
    Route::post('get-error-string', [ScormApiController::class, 'getErrorString'])->name('getErrorString');
    Route::post('get-diagnostic', [ScormApiController::class, 'getDiagnostic'])->name('getDiagnostic');
});
