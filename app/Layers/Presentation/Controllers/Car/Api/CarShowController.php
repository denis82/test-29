<?php

namespace App\Layers\Presentation\Controllers\Car\Api;

use App\Layers\UseCase\Car\CarShowUseCase;
use App\Layers\Presentation\View\Car\CarView;
use App\Layers\Presentation\Controllers\Controller;

class CarShowController extends Controller
{
    private CarView $_carView;
    private CarShowUseCase $_carShowUseCase;

    public function __construct(
        CarView $carView,
        CarShowUseCase $carShowUseCase)
    {
         $this->_carView = $carView;
         $this->_carShowUseCase = $carShowUseCase;
    }

    public function show(int $id): \Illuminate\Http\JsonResponse
    {

        $car = $this->_carView->toInstance(
            $this->_carShowUseCase->getCarById($id)
        );
        return response()->json(['data' => $car]);
    }
}
