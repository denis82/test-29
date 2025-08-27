<?php

namespace App\Layers\Persistence\Model\Car;

use App\Layers\Domain\Car\Entity\BrandDomain;
use App\Layers\Persistence\Entity\Car\BrandPersistence;

class BrandModel
{
    public function toDomain(BrandPersistence $carPersistence): BrandDomain
    {
        return new BrandDomain(
            $carPersistence->getId(),
            $carPersistence->getName(),
        );
    }
    public function fromDomain(BrandDomain $car): BrandPersistence
    {
        return new BrandPersistence(
            $car->getBrandId(),
            $car->getBrandName(),
        );
    }
}
