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

//task 1 pages
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/filaments', [FilamentController::class, 'index'])->name('filaments.index');
Route::get('/designs',[DesignController::class, 'index'])->name('designs.index');
Route::get('/print-jobs',[PrintJobController::class, 'index'])->name('print_jobs.index');

//Filament
//create
Route::post('/filaments', [FilamentController::class, 'store'])->name('filaments.store');
Route::get('/filaments/create', [FilamentController::class, 'create'])->name('filaments.create');

//edit
Route::get('/filaments/{id}/edit', [FilamentController::class, 'edit'])->name('filaments.edit');
Route::put('/filaments/{id}', [FilamentController::class, 'update'])->name('filaments.update');
//delete
Route::delete('/filaments/{id}', [FilamentController::class, 'destroy'])->name('filaments.destroy');

//designs
//store
Route::post('/designs', [DesignController::class, 'store'])->name('designs.store');
//dele
Route::delete('/designs/{id}', [DesignController::class, 'destroy'])->name('designs.destroy');

//printjobs
Route::post('/print-jobs', [PrintJobController::class, 'store'])->name('print_jobs.store');
Route::get('/print-jobs/{id}/edit', [PrintJobController::class, 'edit'])->name('print_jobs.edit');
Route::put('/print-jobs/{id}', [PrintJobController::class, 'update'])->name('print_jobs.update');
Route::delete('/print-jobs/{id}', [PrintJobController::class, 'destroy'])->name('print_jobs.destroy');
