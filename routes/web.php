<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\NicknameController;
use App\Models\Feature;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FeatureController;
use App\Http\Controllers\LocalizationController;
use App\Http\Controllers\IssueController;

// ログインフォーム表示ルート
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login')->middleware('guest');
// ログイン処理ルート
Route::post('login', [LoginController::class, 'login'])->middleware('guest');
// ログアウトルート
Route::post('logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// ニックネーム追加ルート
Route::middleware(['auth'])->group(function () {
    // ニックネーム追加フォーム表示ルート
    Route::get('add-nickname', [NicknameController::class, 'create'])->name('nickname.create');
    // ニックネーム保存ルート
    Route::post('add-nickname', [NicknameController::class, 'store'])->name('nickname.store');
});

// ホームページルートのミドルウェアを更新
Route::get('home', function () {
    // featuresテーブルから全ての機能を取得
    $features = Feature::all();
    // 認証済みユーザーはapp-layout.blade.phpでAuth::user()を使って取得するため、ここでは渡さない
    // homeビューにfeaturesのみを渡す
    return view('home', compact('features'));
})->name('home')->middleware(['auth', 'nickname.ensure']);

// プロフィールルート (認証とニックネームが必要)
Route::middleware(['auth', 'nickname.ensure'])->group(function () {
    // プロフィール編集フォーム表示ルート
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    // プロフィール更新処理ルート
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// 言語切り替えルート (ミドルウェアはbootstrap/app.phpでグローバルに適用されるためここでは不要)
Route::get('/language/{locale}', [LocalizationController::class, 'setLocale'])
    ->name('language.set');

// Issueルート (認証とニックネームが必要)
Route::middleware(['auth', 'nickname.ensure'])->group(function () {
    Route::resource('issues', IssueController::class);
});
