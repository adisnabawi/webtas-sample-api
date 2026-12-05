<?php

use App\Http\Controllers\ReportController;
use App\Http\Controllers\UsersController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Every route except login runs through the "verify.token" middleware, which
| resolves the authenticated user.
|
| Clients should send the token in an "Authorization: Bearer" header and use
| the token-less routes at the top of the group: a token in the URL ends up
| in server, proxy and browser logs. The "/{token}" routes are kept so older
| clients keep working.
|
*/

Route::post('login', [UsersController::class, 'login'])
    ->middleware('throttle:10,1')
    ->name('login');

Route::middleware(['throttle:60,1', 'verify.token'])->group(function () {
    // Token in the Authorization header. Registered before "report/{token}" so
    // that "report/download" is not read as a token.
    Route::get('history', [UsersController::class, 'history'])->name('bearer.history');
    Route::post('timein', [UsersController::class, 'timein'])->name('bearer.timein');
    Route::get('profile', [UsersController::class, 'profile'])->name('bearer.profile');
    Route::get('report/download', [UsersController::class, 'reportDownload'])->name('bearer.report.download');
    Route::post('logout', [UsersController::class, 'logout'])->name('bearer.logout');

    // Token as the last path segment (legacy).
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
