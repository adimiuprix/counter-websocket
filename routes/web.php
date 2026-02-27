<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CounterController;

Route::get('/', [CounterController::class, 'index']);
Route::post('/increment', [CounterController::class, 'increment'])->name('counter.increment');
