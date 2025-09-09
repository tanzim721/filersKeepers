<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\SocialAuthController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', function () { 
    return view('welcome'); 
})->name('login');

Route::get('/auth/{provider}/redirect', [SocialAuthController::class, 'redirect'])->name('auth.redirect');
Route::get('/auth/{provider}/callback', [SocialAuthController::class, 'callback'])->name('auth.callback');
Route::post('/logout', [SocialAuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/sync-all', [DashboardController::class, 'syncAll'])->name('sync.all');
    Route::post('/tickets/{ticket}/sync', [DashboardController::class, 'syncSingle'])->name('sync.single');
    Route::resource('tickets', TicketController::class)->except(['show', 'destroy']);
});
