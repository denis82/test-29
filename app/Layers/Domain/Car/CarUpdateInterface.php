<?php

namespace App\Layers\Domain\Car;

use App\Layers\Domain\Car\Entity\CarDomain;

interface CarUpdateInterface
{
    public function save(int $id, CarDomain $car): void;
}
