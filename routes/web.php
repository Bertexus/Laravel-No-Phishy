<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VerifyController;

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

Route::get('/', [VerifyController::class, 'index'])->name('home');

Route::post('/',[VerifyController::class, 'index'])->name('reset');

Route::post('/verify', [VerifyController::class, 'verify']);

Route::get('/about', [VerifyController::class, 'about']);
