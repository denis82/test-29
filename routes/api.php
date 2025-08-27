<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Layers\Presentation\Controllers\Car\Api\CarModelsController;

use App\Layers\Presentation\Controllers\Car\Api\CarIndexController;
use App\Layers\Presentation\Controllers\Car\Api\CarStoreController;
use App\Layers\Presentation\Controllers\Car\Api\CarDestroyController;
use App\Layers\Presentation\Controllers\Car\Api\ModelIndexController;
use App\Layers\Presentation\Controllers\Car\Api\BrandIndexController;
use App\Layers\Presentation\Controllers\Car\Api\CarShowController;
use App\Layers\Presentation\Controllers\Car\Api\CarUpdateController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/brand/{id}/model', [CarModelsController::class, 'index'])->name('index.brand');

Route::put('/car/{id}', [CarUpdateController::class, 'update'])->name('car.update');
Route::get('/model', [ModelIndexController::class, 'index'])->name('index.model');
Route::get('/brand', [BrandIndexController::class, 'index'])->name('index.brand');
Route::put('/car/{id}', [CarUpdateController::class, 'update'])->name('car.update');
Route::get('/car', [CarIndexController::class, 'index'])->name('car.index');
Route::post('/car', [CarStoreController::class, 'store'])->name('car.store');
Route::get('/car/{id}', [CarShowController::class, 'show'])->name('car.show');
Route::delete('/car/{id}', [CarDestroyController::class, 'destroy'])->name('car.destroy');
