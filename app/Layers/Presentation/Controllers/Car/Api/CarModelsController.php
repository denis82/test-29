<?php

namespace App\Layers\Presentation\Controllers\Car\Api;

use App\Layers\Presentation\View\Car\ModelView;
use App\Layers\UseCase\Car\Api\CarModelsUseCase;
use App\Layers\Presentation\Controllers\Controller;


class CarModelsController extends Controller
{
    private ModelView $_modelView;
    private CarModelsUseCase $_carModelsUseCase;

    public function __construct(
        ModelView $modelView,
        CarModelsUseCase $getAllModelsUseCase)
    {
        $this->_modelView = $modelView;
        $this->_carModelsUseCase = $getAllModelsUseCase;
    }

    public function index(int $id): \Illuminate\Http\JsonResponse
    {
        $models = $this->_modelView->toArray(
            $this->_carModelsUseCase->getAllById($id)
        );
        return response()->json(['models' => $models]);
    }
}
