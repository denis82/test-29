<?php

namespace App\Layers\UseCase\Car;

use App\Layers\Domain\Car\CarBuilder;
use App\Layers\Domain\Car\Dto\CreateCarDto;
use App\Layers\Domain\Car\CarUpdateInterface;

class CarUpdateUseCase
{
    private CarBuilder $_carBuilder;
    private CarUpdateInterface $_saveCar;

    public function __construct(CarBuilder $carBuilder, CarUpdateInterface $saveCar)
    {
        $this->_saveCar = $saveCar;
        $this->_carBuilder = $carBuilder;
    }

    public function update(int $id, CreateCarDto $createCarDto): void
    {
        $car = $this->_carBuilder->make($createCarDto);
        $this->_saveCar->save($id, $car);
    }
}
