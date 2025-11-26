<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CmsPageController;
use App\Http\Controllers\Admin\ListableSectionController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\VariationController;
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
            Route::get('cms-pages/{page}/view', [CmsPageController::class, 'show'])->name('page.view');
            Route::put('cms-pages/{page}/update-data', [CmsPageController::class, 'updatePageData'])->name('pages.update-data');
            Route::get('/{page}/listable-sections', [ListableSectionController::class, 'index'])->name('pages.listable-sections.index');
            Route::get('/{page}/sections/{section}/items/create', [ListableSectionController::class, 'createItem'])->name('pages.sections.items.create');
            Route::post('/{page}/sections/{section}/items', [ListableSectionController::class, 'storeItem'])->name('pages.sections.items.store');
            Route::get('/{page}/sections/{section}/items/{item}/edit', [ListableSectionController::class, 'editItem'])->name('pages.sections.items.edit');
            Route::put('/{page}/sections/{section}/items/{item}', [ListableSectionController::class, 'updateItem'])->name('pages.sections.items.update');
            Route::delete('/{page}/sections/{section}/items/{item}', [ListableSectionController::class, 'destroyItem'])->name('pages.sections.items.destroy');
        });

        Route::prefix('categories')->name('categories.')->group(function () {
            Route::get('/', [CategoryController::class, 'index'])->name('index');
            Route::get('/create', [CategoryController::class, 'create'])->name('create');
            Route::post('/', [CategoryController::class, 'store'])->name('store');
            Route::get('/{category}/edit', [CategoryController::class, 'edit'])->name('edit');
            Route::put('/{category}', [CategoryController::class, 'update'])->name('update');
            Route::delete('/{category}', [CategoryController::class, 'destroy'])->name('destroy');

            Route::post('/bulk-action', [CategoryController::class, 'bulkAction'])->name('bulk.action');
            Route::post('/check-slug', [CategoryController::class, 'checkSlug'])->name('check.slug');
        });

        Route::prefix('products')->name('products.')->group(function () {
            Route::get('/', [ProductController::class, 'index'])->name('index');
            Route::get('/create', [ProductController::class, 'create'])->name('create');
            Route::post('/', [ProductController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [ProductController::class, 'edit'])->name('edit');
            Route::put('/{id}', [ProductController::class, 'update'])->name('update');
            Route::delete('/{id}', [ProductController::class, 'destroy'])->name('destroy');
            Route::post('/bulk-action', [ProductController::class, 'bulkAction'])->name('bulk.action');
        });

        Route::prefix('variations')->name('variations.')->group(function () {
            Route::get('/', [VariationController::class, 'index'])->name('index');
            Route::get('/create', [VariationController::class, 'create'])->name('create');
            Route::post('/', [VariationController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [VariationController::class, 'edit'])->name('edit');
            Route::put('/{id}', [VariationController::class, 'update'])->name('update');
            Route::delete('/{id}', [VariationController::class, 'destroy'])->name('destroy');
            Route::post('/bulk-action', [VariationController::class, 'bulkAction'])->name('bulk.action');

            Route::post('/variations/get-options', [VariationController::class, 'getOptions'])->name('getOptions');

            Route::post('/{variationId}/options', [VariationController::class, 'storeOption'])->name('options.store');
            Route::put('/options/{optionId}', [VariationController::class, 'updateOption'])->name('options.update');
            Route::delete('/options/{optionId}', [VariationController::class, 'destroyOption'])->name('options.destroy');
        });

        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('settings', [SettingController::class, 'store'])->name('settings.store');
    });
});

// require __DIR__ . '/auth.php';
Route::get('/login', function () {
    return redirect()->route('admin.loginView')->with('error', 'Please login first.');
})->name('login');
