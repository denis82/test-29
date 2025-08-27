<?php

namespace App\Layers\Presentation\Controllers\Car;

use App\Layers\UseCase\Car\CarEditUseCase;
use App\Layers\Presentation\View\Car\CarView;
use App\Layers\Presentation\View\Car\ModelView;
use App\Layers\Presentation\View\Car\BrandView;
use App\Layers\Presentation\Controllers\Controller;

class CarEditController extends Controller
{
    private CarView $_carView;
    private ModelView $_modelView;
    private BrandView $_brandView;
    private CarEditUseCase $_carEditUseCase;

    public function __construct(
        CarView $carView,
        BrandView $brandView,
        ModelView $modelView,
        CarEditUseCase $carEditUseCase)
    {
         $this->_carView = $carView;
         $this->_modelView = $modelView;
         $this->_brandView = $brandView;
         $this->_carEditUseCase = $carEditUseCase;
    }

    public function edit(int $id)
    {
        $car = $this->_carView->toInstance($this->_carEditUseCase->getCarById($id));
        $models = $this->_modelView->toArray($this->_carEditUseCase->getAllModels());
        $brands = $this->_brandView->toArray($this->_carEditUseCase->getAllBrands());

        return view('car/edit', [
            'car' => $car,
            'brands' => $brands,
            'models' => $models,
        ]);
    }
}
