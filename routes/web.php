<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcom');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminController::class, 'loginView'])->name('loginView');
    Route::post('/login', [AdminController::class, 'login'])->name('login');
    Route::get('/logout', [AdminController::class,'adminLogout'])->name('logout');

    Route::middleware(['auth:web', 'IsAdmin'])->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/calendar', [AdminController::class, 'calendar'])->name('calendar');


        Route::prefix('cms-builder')->name('cms-builder.')->group(function () {
            Route::resource('pages', PageController::class);
        });
    });
});

// require __DIR__ . '/auth.php';
Route::get('/login', function () {
    return redirect()->route('admin.loginView')->with('error', 'Please login first.');
})->name('login');
