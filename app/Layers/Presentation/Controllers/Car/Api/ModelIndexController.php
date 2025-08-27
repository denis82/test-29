<?php

namespace App\Layers\Presentation\Controllers\Car\Api;

use App\Layers\Presentation\View\Car\ModelView;
use App\Layers\UseCase\Car\GetAllModelsUseCase;
use App\Layers\Presentation\Controllers\Controller;


class ModelIndexController extends Controller
{
    private ModelView $_modelView;
    private GetAllModelsUseCase $_getAllModelsUseCase;

    public function __construct(
        ModelView $modelView,
        GetAllModelsUseCase $getAllModelsUseCase)
    {
        $this->_modelView = $modelView;
        $this->_getAllModelsUseCase = $getAllModelsUseCase;
    }

    public function index(): \Illuminate\Http\JsonResponse
    {
        $models = $this->_modelView->toArray(
            $this->_getAllModelsUseCase->getAll()
        );
        return response()->json(['data' => $models]);
    }
}
