<?php

namespace App\Layers\UseCase\Car;

use App\Layers\Domain\Car\GetAllCarsInterface;

class GetAllCarsUseCase
{
    private GetAllCarsInterface $_getAllCars;

    public function __construct(GetAllCarsInterface $getCars)
    {
         $this->_getAllCars = $getCars;
    }

    public function getAll(): array
    {
        return $this->_getAllCars->getAll();
    }
    public function getAllCarsWithBrandAndModel(): array
    {
        return $this->_getAllCars->getAllCarsWithBrandAndModel();
    }
}
