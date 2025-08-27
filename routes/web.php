<?php

use Illuminate\Support\Facades\Route;
use App\Layers\Presentation\Controllers\Car\CarIndexController;
use App\Layers\Presentation\Controllers\Car\CarStoreController;
use App\Layers\Presentation\Controllers\Car\CarDestroyController;
use App\Layers\Presentation\Controllers\Car\ModelIndexController;
use App\Layers\Presentation\Controllers\Car\BrandIndexController;
use App\Layers\Presentation\Controllers\Car\CarUpdateController;
use App\Layers\Presentation\Controllers\Car\CarShowController;
use App\Layers\Presentation\Controllers\Car\CarEditController;
use App\Layers\Presentation\Controllers\Car\CarCreateController;


Route::get('/model', [ModelIndexController::class, 'index'])->name('index.model');
Route::get('/brand', [BrandIndexController::class, 'index'])->name('index.brand');

Route::get('/car', [CarIndexController::class, 'index'])->name('car.index');
Route::post('/car', [CarStoreController::class, 'store'])->name('car.store');
Route::get('/car/create', [CarCreateController::class, 'create'])->name('car.create');
Route::get('/car/{id}/edit', [CarEditController::class, 'edit'])->name('car.edit');
Route::put('/car/{id}', [CarUpdateController::class, 'update'])->name('car.update');
Route::get('/car/{id}', [CarShowController::class, 'show'])->name('car.show');
Route::delete('/car/{id}', [CarDestroyController::class, 'destroy'])->name('car.destroy');


Route::get('/', function () {return view('welcome'); });
