<?php

use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\PointageController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('pointage.index'));

Route::resource('employees', EmployeeController::class)
    ->only(['index', 'create', 'store', 'destroy']);

Route::get('/pointage', [PointageController::class, 'index'])->name('pointage.index');
Route::post('/pointage/arrivee', [PointageController::class, 'arrivee'])->name('pointage.arrivee');
Route::post('/pointage/depart', [PointageController::class, 'depart'])->name('pointage.depart');
Route::get('/historique', [PointageController::class, 'historique'])->name('pointage.historique');