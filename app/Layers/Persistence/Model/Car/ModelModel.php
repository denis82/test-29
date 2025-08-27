<?php

namespace App\Layers\Persistence\Model\Car;

use App\Layers\Domain\Car\Entity\ModelDomain;
use App\Layers\Persistence\Entity\Car\ModelPersistence;

class ModelModel
{
    public function toDomain(ModelPersistence $carPersistence): ModelDomain
    {
        return new ModelDomain(
            $carPersistence->getId(),
            $carPersistence->getName(),
        );
    }
    public function fromDomain(ModelDomain $car): ModelPersistence
    {
        return new ModelPersistence(
            $car->getModelId(),
            $car->getModelName(),
        );
    }
}
