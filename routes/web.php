<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\RevisorController;
use App\Http\Controllers\WriterController;

Route::middleware('writer')->group(function () {
    Route::get('/article/create', [ArticleController::class, 'create'])->name('article.create');
    Route::post('/article', [ArticleController::class, 'store'])->name('article.store');
    Route::get('writer/dashboard', [WriterController::class, 'dashboard'])->name('writer.dashboard');
    Route::get('articles/{article}/edit', [ArticleController::class, 'edit'])->name('article.edit');
    Route::put('articles/{article}', [ArticleController::class, 'update'])->name('article.update');
    Route::delete('articles/{article}', [ArticleController::class, 'destroy'])->name('article.destroy');
});

Route::get('/', [PublicController::class, 'homepage'])->name('homepage');
// Route::get('/article/create', [ArticleController::class, 'create'])->name('article.create');
// Route::post('/article', [ArticleController::class, 'store'])->name('article.store');
Route::get('/articles', [ArticleController::class, 'index'])->name('article.index');
Route::get('/article/{article}', [ArticleController::class, 'show'])->name('article.show');
Route::get('/articles/category/{category}', [ArticleController::class, 'byCategory'])->name('article.by-category');
Route::get('/articles/user/{user}', [ArticleController::class, 'byUser'])->name('article.by-user');
Route::get('/careers', [PublicController::class, 'careers'])->name('careers');
Route::post('/careers', [PublicController::class, 'careersSubmit'])->name('careers.submit');
Route::get('/search', [ArticleController::class, 'search'])->name('article.search');

Route::middleware('admin')->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/accept-admin/{user}', [AdminController::class, 'acceptAdmin'])->name('admin.accept-admin');
    Route::get('/admin/accept-revisor/{user}', [AdminController::class, 'acceptRevisor'])->name('admin.accept-revisor');
    Route::get('/admin/accept-writer/{user}', [AdminController::class, 'acceptWriter'])->name('admin.accept-writer');
    Route::get('/admin/tag/{tag}', [AdminController::class, 'updateTag'])->name('admin.tag.update');
    Route::delete('/admin/delete/tag/{tag}', [AdminController::class, 'destroyTag'])->name('admin.tag.destroy');
    Route::put('/admin/edit/category/{category}', [AdminController::class, 'updateCategory'])->name('admin.category.update');
    Route::delete('/admin/delete/category/{category}', [AdminController::class, 'destroyCategory'])->name('admin.category.destroy');
    Route::post('/admin/category/store', [AdminController::class, 'storeCategory'])->name('admin.category.store');
});

Route::middleware('revisor')->group(function () {
    Route::get('/revisor/dashboard', [RevisorController::class, 'dashboard'])->name('revisor.dashboard');
    Route::get('/revisor/accept/{article}', [RevisorController::class, 'accept'])->name('revisor.accept');
    Route::get('/revisor/reject/{article}', [RevisorController::class, 'reject'])->name('revisor.reject');
    Route::get('/revisor/reset/{article}', [RevisorController::class, 'reset'])->name('revisor.reset');
});


