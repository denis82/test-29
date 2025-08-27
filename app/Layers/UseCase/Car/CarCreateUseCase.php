<?php

namespace App\Layers\UseCase\Car;

use App\Layers\Domain\Car\GetAllModelsInterface;
use App\Layers\Domain\Car\GetAllBrandsInterface;

class CarCreateUseCase
{
    private GetAllModelsInterface $_getAllModels;
    private GetAllBrandsInterface $_getAllBrands;

    public function __construct(GetAllModelsInterface $getAllModels, GetAllBrandsInterface $getAllBrands)
    {
        $this->_getAllModels = $getAllModels;
        $this->_getAllBrands = $getAllBrands;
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
