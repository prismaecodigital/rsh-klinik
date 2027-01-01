<?php

use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\SubmissionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PublicArticleController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/artikel', [PublicArticleController::class, 'index'])->name('articles.index');
Route::get('/artikel/{slug}', [PublicArticleController::class, 'show'])->name('articles.show');

require __DIR__.'/auth.php';

Route::middleware(['auth', 'active'])
    ->prefix('cms')
    ->name('cms.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('categories', CategoryController::class)->only(['index', 'store', 'update']);
        Route::delete('/delete-category/{category}', [CategoryController::class, 'categoryDestroy'])->name('del-category.destroy');
        Route::delete('/delete-tag/{tag}', [CategoryController::class, 'tagDestroy'])->name('del-tag.destroy');

        Route::post('articles/{article}/update', [ArticleController::class, 'update'])->name('articles.update-post');
        Route::resource('articles', ArticleController::class)->except(['show']);

        Route::resource('faqs', FaqController::class)->except(['show']);

        Route::get('/submissions', [SubmissionController::class, 'index'])->name('submissions.index');
        Route::get('/submissions/{submission}', [SubmissionController::class, 'show'])->name('submissions.show');

        Route::middleware('superadmin')->group(function () {
            Route::patch('users/{user}/toggle-active', [UserController::class, 'toggleActive'])->name('users.toggle-active');
            Route::put('users/{user}/permissions', [UserController::class, 'syncPermissions'])->name('users.permissions.sync');
            Route::resource('users', UserController::class)->except(['show']);
        });
    });
