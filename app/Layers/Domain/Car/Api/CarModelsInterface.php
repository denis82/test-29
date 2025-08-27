<?php

namespace App\Layers\Domain\Car\Api;

interface CarModelsInterface
{
    public function getAllById(int $id): array;
}
