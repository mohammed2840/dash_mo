<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Tempcontroller;   // عدّل الاسم لو كان TempController
use App\Http\Controllers\ProductController;

/*
|--------------------------------------------------------------------------
| قيد عام للباراميتر {product} ليكون رقميًا فقط
|--------------------------------------------------------------------------
*/
Route::pattern('product', '[0-9]+');

/*
|--------------------------------------------------------------------------
| توافق روابط القالب القديمة (Signin/Signup) → Breeze
|--------------------------------------------------------------------------
*/
Route::get('/signin', fn () => redirect()->route('login'))->name('signin');
Route::get('/signup', fn () => redirect()->route('register'))->name('signup');

/*
|--------------------------------------------------------------------------
| كل شيء خلف auth + verified (الوضع الصارم)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {

    // الهوم → الأصناف
    Route::get('/',     fn () => redirect()->route('products.index'))->name('home');
    Route::get('/home', fn () => redirect()->route('products.index'))->name('home.legacy');

    // موارد الأصناف كاملة (عرض + CRUD) — كلّها محمية
    Route::resource('products', ProductController::class);

    // صفحات القالب (محميّة في الوضع الصارم)
    Route::get('/setting', [Tempcontroller::class, 'setting'])->name('setting');
    Route::get('/invoice', [Tempcontroller::class, 'invoice'])->name('invoice');
    Route::get('/blank',   [Tempcontroller::class, 'blank'])->name('blank');
    Route::get('/alert',   [Tempcontroller::class, 'alert'])->name('alert');
    Route::get('/grid',    [Tempcontroller::class, 'grid'])->name('grid');
    Route::get('/card',    [Tempcontroller::class, 'card'])->name('card');
    Route::get('/typo',    [Tempcontroller::class, 'typo'])->name('typo');
    Route::get('/button',  [Tempcontroller::class, 'button'])->name('button');
    Route::get('/general', [Tempcontroller::class, 'general'])->name('general');
    Route::get('/icon',    [Tempcontroller::class, 'icon'])->name('icon');
    Route::get('/form',    [Tempcontroller::class, 'form'])->name('form');
    Route::get('/chart',   [Tempcontroller::class, 'chart'])->name('chart');
    Route::get('/maps',    [Tempcontroller::class, 'maps'])->name('maps');

    // ملف بروفايل القالب (اختياري)
    Route::get('/ui-profile', [Tempcontroller::class, 'profile'])->name('ui.profile');

    // Breeze: البروفايل + الداشبورد
    Route::get('/dashboard', fn () => redirect()->route('products.index'))->name('dashboard');
    Route::get('/profile',    [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',  [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| مسارات الأوث الخاصة بـ Breeze
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';
