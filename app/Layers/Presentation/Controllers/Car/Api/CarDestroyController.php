<?php

namespace App\Layers\Presentation\Controllers\Car\Api;

use App\Layers\UseCase\Car\CarDestroyUseCase;
use App\Layers\Presentation\View\Car\CarView;
use App\Layers\Presentation\Controllers\Controller;

class CarDestroyController extends Controller
{
     private CarView $_carView;
     private CarDestroyUseCase $_carDestroyUseCase;

     public function __construct(
         CarView $carView,
         CarDestroyUseCase $carDestroyUseCase)
     {
          $this->_carView = $carView;
          $this->_carDestroyUseCase = $carDestroyUseCase;
    }

    public function destroy(int $id): \Illuminate\Http\JsonResponse
    {
        $this->_carDestroyUseCase->delete($id);

        return response()->json(['data' => 'ok']);
    }
}
