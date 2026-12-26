<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FilamentController;
use App\Http\Controllers\DesignController;
use App\Http\Controllers\PrintJobController;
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

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/filaments', [FilamentController::class, 'index'])->name('filaments.index');
Route::get('/designs',[DesignController::class, 'index'])->name('designs.index');
Route::get('/print-jobs',[PrintJobController::class, 'index'])->name('print_jobs.index');


