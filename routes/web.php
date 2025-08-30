<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\MainController;



Route::middleware('guest')->group(function () { 
    Route::get('/', [MainController::class, 'index'])->name('/');
    
});

/*
Route::middleware('guest')->group(function () { 
    Route::get('/', [LoginController::class, 'index'])->name('/');
    Route::post('login_submit', [LoginController::class, 'Login_Check'])->name('login_submit');
    
});

Route::middleware('auth')->group(function () { 
    Route::get('dashboard',[UserController::class, 'Dashboard'])->name('dashboard');
    Route::get('logout', [LoginController::class, 'Logout'])->name('logout'); 
});


*/






