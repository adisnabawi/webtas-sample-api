<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\UsersController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::middleware(['throttle:60,1', 'verify.token'])->group(function () {
    Route::get('/maps', [UsersController::class, 'maps'])->name('maps');
    Route::get('/webview/kedatangan/{token}', [UsersController::class, 'webview'])->name('webview');
});
