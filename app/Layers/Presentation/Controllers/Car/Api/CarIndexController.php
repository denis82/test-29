<?php

namespace App\Layers\Presentation\Controllers\Car\Api;

use App\Layers\Presentation\View\Car\CarView;
use App\Layers\UseCase\Car\GetAllCarsUseCase;
use App\Layers\Presentation\Controllers\Controller;

class CarIndexController extends Controller
{
    private CarView $_carView;
    private GetAllCarsUseCase $_getAllCarsUseCase;

    public function __construct(
        CarView $carView,
        GetAllCarsUseCase $getAllCarsUseCase)
    {
         $this->_carView = $carView;
         $this->_getAllCarsUseCase = $getAllCarsUseCase;
    }

    public function index(): \Illuminate\Http\JsonResponse
    {

        $cars = $this->_carView->toArray(
            $this->_getAllCarsUseCase->getAllCarsWithBrandAndModel()
        );
        return response()->json(['data' => $cars]);
    }
}
