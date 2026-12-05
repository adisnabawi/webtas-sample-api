<?php

use App\Http\Controllers\ReportController;
use App\Http\Controllers\UsersController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| The mobile client sends the session token as the last path segment, so the
| URL shapes below are kept stable. Every route except login runs through
| the "verify.token" middleware, which resolves the authenticated user.
|
*/

Route::post('login', [UsersController::class, 'login'])
    ->middleware('throttle:10,1')
    ->name('login');

Route::middleware(['throttle:60,1', 'verify.token'])->group(function () {
    Route::get('history/{token}', [UsersController::class, 'history'])->name('history');
    Route::post('timein/{token}', [UsersController::class, 'timein'])->name('timein');
    Route::get('profile/{token}', [UsersController::class, 'profile'])->name('profile');
    Route::get('report/download/{token}', [UsersController::class, 'reportDownload'])->name('report.download');
    Route::post('upload/image', [UsersController::class, 'uploadPicture'])->name('upload.image');
    Route::get('places', [UsersController::class, 'places'])->name('places');
    Route::get('logout/{token}', [UsersController::class, 'logout'])->name('logout');
    Route::get('report/{token}', [ReportController::class, 'index'])->name('report');
    Route::get('kedatangan/{token}', [ReportController::class, 'attendance'])->name('attendance');
});
