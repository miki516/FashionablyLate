<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// お問い合わせフォーム入力ページ
Route::get('/', [ContactController::class, 'create'])->name('contacts.create');

// お問い合わせフォーム確認ページ
Route::post('/confirm', [ContactController::class, 'confirm']);

// 送信（DB保存） POST /contacts → 保存後 /thanks へ
Route::post('/contacts', [ContactController::class, 'store']);

// サンクスページ
Route::get('/thanks', function () {
    return view('contacts.thanks');
})->name('contacts.thanks');

// 管理者用ページ
Route::middleware(['auth'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('contacts.index');
    Route::delete('/contacts/{id}', [ContactController::class, 'destroy'])->name('contacts.destroy');
}); 

Route::get('/contacts/export', [ContactController::class, 'export'])
    ->middleware('auth')     // 認証が必要なら
    ->name('contacts.export');

Route::post('/confirm/back', [ContactController::class, 'back'])->name('contacts.back');