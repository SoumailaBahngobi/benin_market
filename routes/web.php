<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MarcheController;


Route::get('/', function () {return view('layouts.index');})->name('layouts.index');


Route::get('/marches', [MarcheController::class, 'index'])->name('marche.index');
Route::get('/marches/create', [MarcheController::class, 'create'])->name('marche.create');
Route::post('/marches', [MarcheController::class, 'store'])->name('marche.store');
// Route::get('/marches/{Marche}', [MarcheController::class, 'show'])->name('marche.show');
// Route::get('/marches/{Marche}/edit', [MarcheController::class, 'edit'])->name('marche.edit');
// Route::put('/marches/{Marche}', [MarcheController::class, 'update'])->name('marche.update');
// Route::delete('/marches/{Marche}', [MarcheController::class, 'destroy'])->name('marche.destroy')
