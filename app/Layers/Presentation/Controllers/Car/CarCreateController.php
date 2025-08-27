<?php

namespace App\Layers\Presentation\Controllers\Car;

use App\Layers\UseCase\Car\CarCreateUseCase;
use App\Layers\Presentation\View\Car\ModelView;
use App\Layers\Presentation\View\Car\BrandView;
use App\Layers\Presentation\Controllers\Controller;

class CarCreateController extends Controller
{
    private ModelView $_modelView;
    private BrandView $_brandView;
    private CarCreateUseCase $_carCreateUseCase;

    public function __construct(
        BrandView $brandView,
        ModelView $modelView,
        CarCreateUseCase $carCreateUseCase
    )
    {
        $this->_modelView = $modelView;
        $this->_brandView = $brandView;
        $this->_carCreateUseCase = $carCreateUseCase;
    }

    public function create()
    {
        $models = $this->_modelView->toArray($this->_carCreateUseCase->getAllModels());
        $brands = $this->_brandView->toArray($this->_carCreateUseCase->getAllBrands());

        return view('car/create', [
            'brands' => $brands,
            'models' => $models,
        ]);
    }
}
