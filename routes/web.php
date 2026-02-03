<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ServiceOffersController;
use App\Http\Controllers\ServicesController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'doLogin'])->name('do.login');

Route::get('/registration', [AuthController::class, 'registration'])->name('register');
Route::post('/registration', [AuthController::class, 'register'])->name('do.register');

//test route with permission middleware
Route::post('/logout', [AuthController::class, 'logout'])->name('logout'); //->middleware('permission:can_logout');


// test route with role middleware
Route::middleware(['auth', 'role:admin,service,client'])->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
});

// rutes for service role
Route::middleware(['auth', 'role:service'])->group(function () {
    Route::get('/service', [ServicesController::class, 'index'])->name('service.index');
    Route::post('/service', [ServicesController::class, 'store'])->name('service.store');
    Route::get('/service/show/{service}', [ServicesController::class, 'show'])->name('service.show');
    Route::get('/service/{service}/edit', [ServicesController::class, 'edit'])->name('service.edit');
    Route::delete('/service/{service}', [ServicesController::class, 'destroy'])->name('service.destroy');
    Route::put('/service/{service}', [ServicesController::class, 'update'])->name('service.update');
    Route::get('/service/create', [ServicesController::class, 'create'])->name('service.create');

    Route::post('/service-offer', [ServiceOffersController::class, 'store'])->name('service.offer.store');
    Route::get('/service-offer/show/{serviceOffer}', [ServiceOffersController::class, 'show'])->name('service.offer.show');
    Route::get('/service-offer/{serviceOffer}/{service}/edit', [ServiceOffersController::class, 'edit'])->name('service.offer.edit');
    Route::delete('/service-offer/{serviceOffer}', [ServiceOffersController::class, 'destroy'])->name('service.offer.destroy');
    Route::put('/service-offer/{serviceOffer}', [ServiceOffersController::class, 'update'])->name('service.offer.update');
    Route::get('/service-offer/create/{service}', [ServiceOffersController::class, 'create'])->name('service.offer.create');
});
