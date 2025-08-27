<?php

namespace App\Layers\Domain\Car;

use App\Layers\Domain\Car\Entity\CarDomain;

interface CarStoreInterface
{
    public function save(CarDomain $car): void;
}
