<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', [ProductController::class,'index'])->name('product.index');
Route::post('/store', [ProductController::class,'store'])->name('product.store');