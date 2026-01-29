<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('login', [AuthController::class, 'index'])->name('login');
Route::post('login', [AuthController::class, 'doLogin'])->name('do.login');

Route::get('registration', [AuthController::class, 'registration'])->name('register');
Route::post('registration', [AuthController::class, 'register'])->name('do.register');

//test route with permission middleware
Route::post('logout', [AuthController::class, 'logout'])->name('logout'); //->middleware('permission:can_logout');


// test route with role middleware
Route::middleware(['auth', 'role:admin,service,client'])->group(function () {
    Route::get('dashboard', [AuthController::class, 'dashboard']);
});
