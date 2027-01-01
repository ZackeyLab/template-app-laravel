<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

// 公開ルート（誰でもアクセス可能）
Route::middleware('web')->group(function () {

});

// ゲスト専用ルート（未認証のみ）
Route::middleware('guest')->group(function () {

});

// 認証済みルート
Route::middleware('auth')->group(function () {
    Route::get('/profile/{profile}/file', [ProfileController::class, 'file'])->name('profile.file');

    Route::view('/', 'home')->name('home');
});
