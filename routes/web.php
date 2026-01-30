<?php

use App\Http\Controllers\PocTaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PocTaskController::class, 'index'])->name('poc-tasks.index');
Route::post('/tasks', [PocTaskController::class, 'store'])->name('poc-tasks.store');
