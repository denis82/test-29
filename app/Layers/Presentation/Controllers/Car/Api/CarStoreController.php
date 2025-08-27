<?php

namespace App\Layers\Presentation\Controllers\Car\Api;

use App\Layers\Domain\Car\Dto\CreateCarDto;
use App\Layers\Presentation\View\Car\CarView;
use App\Layers\UseCase\Car\CarStoreUseCase;
use App\Layers\Presentation\Controllers\Controller;
use App\Layers\Presentation\Requests\Car\CarStoreRequest;

class CarStoreController extends Controller
{
    private CarView $_carView;
    private CarStoreUseCase $_carStoreUseCase;

    public function __construct(
        CarView $carView,
        CarStoreUseCase $carStoreUseCase)
    {
         $this->_carView = $carView;
         $this->_carStoreUseCase = $carStoreUseCase;
    }

    public function store(CarStoreRequest $carStoreRequest): \Illuminate\Http\JsonResponse
    {

        $validated = $carStoreRequest->validated();

        $createCarDto = new CreateCarDto (
            $validated[CarView::CAR_BRAND],
            $validated[CarView::CAR_MODEL],
            $validated[CarView::CAR_YEAR],
            $validated[CarView::CAR_MILEAGE],
            $validated[CarView::CAR_COLOR]
        );

        $this->_carStoreUseCase->create($createCarDto);

        return response()->json(['data' => 'ok']);
    }

}
