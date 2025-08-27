<?php

namespace App\Layers\Domain\Car;

use App\Layers\Domain\Car\Entity\CarDomain;

interface CarShowInterface
{
    public function getCarById(int $id): CarDomain;
}
