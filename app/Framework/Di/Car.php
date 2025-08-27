<?php

namespace App\Framework\Di;

use App\Layers\Domain\Car\CarShowInterface;
use App\Layers\Domain\Car\CarStoreInterface;
use App\Layers\Domain\Car\CarUpdateInterface;
use App\Layers\Domain\Car\GetAllCarsInterface;
use App\Layers\Domain\Car\CarDestroyInterface;
use App\Layers\Domain\Car\GetAllModelsInterface;
use App\Layers\Domain\Car\GetAllBrandsInterface;
use App\Layers\Domain\Car\Api\CarModelsInterface;
use App\Layers\Persistence\Action\Car\CarShowAction;
use App\Layers\Persistence\Action\Car\CarStoreAction;
use App\Layers\Persistence\Action\Car\DeleteCarAction;
use App\Layers\Persistence\Action\Car\CarUpdateAction;
use App\Layers\Persistence\Action\Car\CarDestroyAction;
use App\Layers\Persistence\Action\Car\GetAllCarsAction;
use App\Layers\Persistence\Action\Car\GetAllModelsAction;
use App\Layers\Persistence\Action\Car\GetAllBrandsAction;
use App\Layers\Persistence\Action\Car\Api\CarModelsAction;

class Car
{
    public function __invoke(): array
    {
        return [
            CarShowInterface::class => CarShowAction::class,
            CarStoreInterface::class => CarStoreAction::class,
            CarUpdateInterface::class => CarUpdateAction::class,
            CarModelsInterface::class => CarModelsAction::class,
            GetAllCarsInterface::class => GetAllCarsAction::class,
            CarDestroyInterface::class => CarDestroyAction::class,
            GetAllModelsInterface::class => GetAllModelsAction::class,
            GetAllBrandsInterface::class => GetAllBrandsAction::class,
        ];
    }
}
