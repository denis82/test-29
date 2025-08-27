<?php

namespace App\Layers\Persistence\Action\Car;

use App\Layers\Persistence\Model\Car\BrandModel;
use App\Layers\Domain\Car\GetAllBrandsInterface;
use App\Layers\Persistence\Entity\Car\BrandPersistence;
use App\Layers\Persistence\Repository\Car\BrandRepository;

class GetAllBrandsAction implements GetAllBrandsInterface
{
    private BrandModel $_BrandModel;
    private BrandRepository $_BrandRepository;

    public function __construct(BrandModel $BrandModel,  BrandRepository $BrandRepository)
    {
        $this->_BrandModel = $BrandModel;
        $this->_BrandRepository = $BrandRepository;
    }

    public function getAll(): array
    {
        return array_map(
            function (BrandPersistence $BrandPersistence){
                return $this->_BrandModel->toDomain($BrandPersistence);
            },
            $this->_BrandRepository->getBrands()
        );
    }
}
