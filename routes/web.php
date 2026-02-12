<?php

use App\Http\Controllers\DataController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/user-check', [DataController::class, 'userView'])->name('user-create');
Route::post('/user-check', [DataController::class, 'userStore'])->name('user-store');
