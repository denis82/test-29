<?php

namespace App\Layers\Presentation\Controllers\Car;

use App\Layers\Domain\Car\Dto\CreateCarDto;
use App\Layers\Presentation\View\Car\CarView;
use App\Layers\UseCase\Car\CarUpdateUseCase;
use App\Layers\Presentation\Controllers\Controller;
use App\Layers\Presentation\Requests\Car\CarStoreRequest;

class CarUpdateController extends Controller
{
    private CarView $_carView;
    private CarUpdateUseCase $_carUpdateUseCase;

    public function __construct(
        CarView $carView,
        CarUpdateUseCase $carUpdateUseCase)
    {
         $this->_carView = $carView;
         $this->_carUpdateUseCase = $carUpdateUseCase;
    }

    public function update(int $id, CarStoreRequest $carStoreRequest)
    {

        $validated = $carStoreRequest->validated();

        $createCarDto = new CreateCarDto (
            $validated[CarView::CAR_BRAND],
            $validated[CarView::CAR_MODEL],
            $validated[CarView::CAR_YEAR],
            $validated[CarView::CAR_MILEAGE],
            $validated[CarView::CAR_COLOR]
        );

        $this->_carUpdateUseCase->update($id, $createCarDto);

        return redirect()->route('car.index')->with('success','Изменения сохранены');
    }

}
