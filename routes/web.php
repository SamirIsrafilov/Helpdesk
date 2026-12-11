<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Auth;




Route::get('/', function () {
    return Auth::check()
    ? redirect()->route('dashboard')
    : redirect()->route('login');
});


// Yalnız qonaqlar
Route::middleware('guest')->group(function(){
    Route::get('/register',[AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[AuthController::class, 'register'])->middleware('throttle:10,1');

    Route::get('/login',[AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',[AuthController::class, 'login'])->middleware('throttle:5,1');
});

// Yalnız login olmuşlar

Route::middleware('auth')->group(function(){
    Route::post('/logout',[AuthController::class,'logout'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');


    //Yalniz admin

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function(){
        Route::get('/users',[UserController::class, 'index'])-> name('users.index');
        Route::patch('/users/{user}/role',[UserController::class, 'update'])->name('users.update');
    });

});