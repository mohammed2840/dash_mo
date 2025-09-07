<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

use App\Http\Controllers\Tempcontroller;
use App\Http\Controllers\ProductController;


Route::pattern('product', '[0-9]+');


Route::redirect('/', '/products')->name('home');
Route::redirect('/home', '/products')->name('home.legacy');


Route::middleware(['auth','verified'])->group(function () {
    Route::get('/setting',  [Tempcontroller::class, 'setting'])->name('setting');
    Route::get('/invoice',  [Tempcontroller::class, 'invoice'])->name('invoice');
    Route::get('/blank',    [Tempcontroller::class, 'blank'])->name('blank');
    Route::get('/alert',    [Tempcontroller::class, 'alert'])->name('alert');
    Route::get('/grid',     [Tempcontroller::class, 'grid'])->name('grid');
    Route::get('/card',     [Tempcontroller::class, 'card'])->name('card');
    Route::get('/typo',     [Tempcontroller::class, 'typo'])->name('typo');
    Route::get('/button',   [Tempcontroller::class, 'button'])->name('button');
    Route::get('/general',  [Tempcontroller::class, 'general'])->name('general');
    Route::get('/icon',     [Tempcontroller::class, 'icon'])->name('icon');
    Route::get('/form',     [Tempcontroller::class, 'form'])->name('form');
    Route::get('/chart',    [Tempcontroller::class, 'chart'])->name('chart');
    Route::get('/maps',     [Tempcontroller::class, 'maps'])->name('maps');


    Route::get('/ui-profile', [Tempcontroller::class, 'profile'])->name('ui.profile');
});


Route::middleware(['auth','verified'])->group(function () {
    Route::resource('products', ProductController::class);
});

Route::middleware(['auth','verified'])->group(function () {
    Route::get('/dashboard', fn () => redirect()->route('products.index'))->name('dashboard');

    Route::get('/profile',    [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',  [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
