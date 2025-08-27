<?php

namespace App\Layers\UseCase\Car;

use App\Layers\Domain\Car\GetAllBrandsInterface;

class GetAllBrandsUseCase
{
    private GetAllBrandsInterface $_getAllBrands;

    public function __construct(GetAllBrandsInterface $getBrands)
    {
         $this->_getAllBrands = $getBrands;
    }

    public function getAll(): array
    {
         return $this->_getAllBrands->getAll();
    }
}
