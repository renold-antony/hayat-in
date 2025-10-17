<?php

use App\Http\Controllers\CreateController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [LoginController::class, 'login'])->name('login');
Route::post('/check', [LoginController::class, 'check'])->name('check');
Route::middleware('admin')->group(function () {
    Route::get('/reg', [LoginController::class, 'reg'])->name('reg');
    Route::post('/sign', [LoginController::class, 'sign'])->name('sign');
    Route::get('/home', [CreateController::class, 'home'])->name('home');
});
