<?php

namespace App\Layers\UseCase\Car;

use App\Layers\Domain\Car\GetAllModelsInterface;

class GetAllModelsUseCase
{
    private GetAllModelsInterface $_getAllModels;

    public function __construct(GetAllModelsInterface $getModels)
    {
         $this->_getAllModels = $getModels;
    }

    public function getAll(): array
    {
         return $this->_getAllModels->getAll();
    }
}
