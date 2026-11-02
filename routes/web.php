<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ArticleController;

Route::get('/', [PublicController::class, 'homepage'])->name('homepage');
Route::get('/article/create', [ArticleController::class, 'create'])->name('article.create');
Route::post('/article', [ArticleController::class, 'store'])->name('article.store');
Route::get('/articles', [ArticleController::class, 'index'])->name('article.index');
Route::get('/article/{article}', [ArticleController::class, 'show'])->name('article.show');
Route::get('/articles/category/{category}', [ArticleController::class, 'byCategory'])->name('article.by-category');
Route::get('/articles/user/{user}', [ArticleController::class, 'byUser'])->name('article.by-user');
Route::get('/careers', [PublicController::class, 'careers'])->name('careers');
Route::post('/careers', [PublicController::class, 'careersSubmit'])->name('careers.submit');
