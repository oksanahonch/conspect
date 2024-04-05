<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ConspectController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\UserController;
use App\Models\Tag;
use Illuminate\Support\Facades\Route;

Route::view('user','user.index')->name('user');

Route::prefix('user') ->middleware('auth') ->group(function () {
    Route::get('/', [UserController::class, 'index'])->name('user');
    //Route::get('conspects/create', [ConspectController::class, 'create'])->name('user.conspects.create');
    //Route::post('conspects', [ConspectController::class, 'store'])->name('user.conspects.store');
    //Route::get('conspects/{conspect}', [ConspectController::class, 'show'])->name('user.conspects.show');
    //Route::get('conspects/{conspect}/edit', [ConspectController::class, 'edit'])->name('user.conspects.edit');
    //Route::put('conspects/{conspect}', [ConspectController::class, 'update'])->name('user.conspects.update');
    //Route::delete('conspects/{conspect}', [ConspectController::class, 'delete'])->name('user.conspects.delete');
});

Route::prefix('user') ->middleware('auth') ->group(function () {
    Route::get('conspects', [ConspectController::class, 'index'])->name('user.conspects');
    Route::get('conspects/create', [ConspectController::class, 'create'])->name('user.conspects.create');
    Route::post('conspects', [ConspectController::class, 'store'])->name('user.conspects.store');
    Route::get('conspects/{conspect}', [ConspectController::class, 'show'])->name('user.conspects.show');
    Route::get('conspects/{conspect}/edit', [ConspectController::class, 'edit'])->name('user.conspects.edit');
    Route::put('conspects/{conspect}', [ConspectController::class, 'update'])->name('user.conspects.update');
    Route::delete('conspects/{conspect}', [ConspectController::class, 'delete'])->name('user.conspects.delete');
});

Route::prefix('user') ->middleware('auth') ->group(function () {
    Route::get('categories', [CategoryController::class, 'index'])->name('user.category');
    Route::get('categories/create', [CategoryController::class, 'create'])->name('user.category.create');
    Route::post('categories', [CategoryController::class, 'store'])->name('user.category.store');
    //Route::get('conspects/{conspect}', [ConspectController::class, 'show'])->name('user.conspects.show');
    Route::get('categories/{categoryToEdit}/edit', [CategoryController::class, 'edit'])->name('user.category.edit');
    Route::put('categories/{category}', [CategoryController::class, 'update'])->name('user.category.update');
    Route::delete('categories/{category}', [CategoryController::class, 'delete'])->name('user.category.delete');
});

Route::prefix('user') ->middleware('auth') ->group(function () {
    Route::get('tags', [TagController::class, 'index'])->name('user.tags');
    Route::get('tags/create', [TagController::class, 'create'])->name('user.tags.create');
    Route::post('tags', [TagController::class, 'store'])->name('user.tags.store');
    Route::get('tags/{tag}', [TagController::class, 'show'])->name('user.tags.show');
    Route::get('tags/{tag}/edit', [TagController::class, 'edit'])->name('user.tags.edit');
    Route::put('tags/{tag}', [TagController::class, 'update'])->name('user.tags.update');
    Route::delete('tags/{tag}', [TagController::class, 'delete'])->name('user.tags.delete');
});

?>