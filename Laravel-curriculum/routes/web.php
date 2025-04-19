<?php

use App\Http\Controllers\FrontPageController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthorController;

// トップページ
Route::get('/', [FrontPageController::class, 'top'])->name('home');

// 著書（books）：一覧・詳細・作成・登録・削除
Route::resource('books', BookController::class);

// ユーザー（users）：一覧・詳細・削除
Route::resource('users', UserController::class)->only([
  'index', 'show', 'destroy']);

// 著者（authors）：一覧・作成・登録
Route::resource('authors', AuthorController::class)->only(['index', 'create', 'store']);
