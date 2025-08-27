<?php

namespace App\Layers\Domain\Car;

use App\Layers\Domain\Car\Entity\CarDomain;

interface CarDestroyInterface
{
    public function delete(int $id): void;
}
