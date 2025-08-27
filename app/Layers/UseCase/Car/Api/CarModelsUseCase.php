<?php

namespace App\Layers\UseCase\Car\Api;

use App\Layers\Domain\Car\Api\CarModelsInterface;

class CarModelsUseCase
{
    private CarModelsInterface $_getCarModels;

    public function __construct(CarModelsInterface $getCarModels)
    {
         $this->_getCarModels = $getCarModels;
    }

    public function getAllById(int $id): array
    {
         return $this->_getCarModels->getAllById($id);
    }
}
