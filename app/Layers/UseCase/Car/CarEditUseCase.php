<?php

namespace App\Layers\UseCase\Car;

use App\Layers\Domain\Car\CarShowInterface;
use App\Layers\Domain\Car\Entity\CarDomain;
use App\Layers\Domain\Car\GetAllModelsInterface;
use App\Layers\Domain\Car\GetAllBrandsInterface;

class CarEditUseCase
{
    private CarShowInterface $_carShow;
    private GetAllModelsInterface $_getAllModels;
    private GetAllBrandsInterface $_getAllBrands;

    public function __construct(CarShowInterface $carShow, GetAllModelsInterface $getAllModels, GetAllBrandsInterface $getAllBrands)
    {
        $this->_carShow = $carShow;
        $this->_getAllModels = $getAllModels;
        $this->_getAllBrands = $getAllBrands;
    }
    public function getCarById(int $id): CarDomain
    {
        return $this->_carShow->getCarById($id);
    }
    public function getAllModels(): array
    {
         return $this->_getAllModels->getAll();
    }
    public function getAllBrands(): array
    {
         return $this->_getAllBrands->getAll();
    }
}
