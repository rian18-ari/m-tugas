<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CreateController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// landing page
Route::get('/', function () {
    return view('welcome');
});

// Route::middleware(['login','web'])->group(function(){
        // dashboard
        Route::get('/dashboard', function () {
            return view('sbadmin');
            })->name('sbadmin');

        Route::get('/datakar', [UserController::class, 'index'])->name('datakar');
        Route::view('create', 'create')->name('create');
        Route::post('create', [UserController::class, 'store'])->name('store');
        Route::delete('create/delete',  [UserController::class, 'destroy'])->name('destroy');
        Route::view('create/edit', [UserController::class, 'update'])->name('edit');
        Route::put('create/edit', [UserController::class, 'update'])->name('update');
// });


  // login
        Route::get('/login', [AuthController::class, 'login'])->name('login');
        Route::post('/login', [AuthController::class, 'proseslogin'])->name('proseslogin');