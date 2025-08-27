<?php

namespace App\Layers\UseCase\Car;

use App\Layers\Domain\Car\CarBuilder;
use App\Layers\Domain\Car\CarDestroyInterface;

class CarDestroyUseCase
{
    private CarBuilder $_carBuilder;
    private CarDestroyInterface $_carDestroy;

    public function __construct(CarDestroyInterface $carDestroy, CarBuilder $carBuilder)
    {
         $this->_carDestroy = $carDestroy;
         $this->_carBuilder = $carBuilder;
    }

    public function delete(int $id): void
    {
        $this->_carDestroy->delete($id);
    }
}
