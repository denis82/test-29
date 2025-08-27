<?php

namespace App\Layers\UseCase\Car;

use App\Layers\Domain\Car\CarBuilder;
use App\Layers\Domain\Car\Dto\CreateCarDto;
use App\Layers\Domain\Car\CarStoreInterface;

class CarStoreUseCase
{
    private CarBuilder $_carBuilder;
    private CarStoreInterface $_saveCar;

    public function __construct(CarBuilder $carBuilder, CarStoreInterface $saveCar)
    {
        $this->_saveCar = $saveCar;
        $this->_carBuilder = $carBuilder;
    }

    public function create(CreateCarDto $createCarDto): void
    {
        $car = $this->_carBuilder->make($createCarDto);
        $this->_saveCar->save($car);
    }
}
