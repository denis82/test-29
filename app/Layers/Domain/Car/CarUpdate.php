<?php

namespace App\Layers\Domain\Car;

use App\Layers\Domain\Car\Dto\CreateCarDto;
use App\Layers\Domain\Car\Entity\CarDomain;

class CarUpdate
{
    public function __construct()
    {
    }

    public function make(CreateCarDto $createCarDto): CarDomain
    {
        // Никакой бизнес логики, ничего не происходит...
        return new CarDomain(
            null,
            $createCarDto->getBrandId(),
            $createCarDto->getModelId(),
            '',
            '',
            $createCarDto->getYear(),
            $createCarDto->getMileage(),
            $createCarDto->getColor(),
        );
    }

}
