<?php

namespace App\Layers\Persistence\Action\Car\Api;

use App\Layers\Persistence\Model\Car\ModelModel;
use App\Layers\Domain\Car\Api\CarModelsInterface;
use App\Layers\Persistence\Entity\Car\ModelPersistence;
use App\Layers\Persistence\Repository\Car\ModelRepository;

class CarModelsAction implements CarModelsInterface
{
    private ModelModel $_modelModel;
    private ModelRepository $_modelRepository;

    public function __construct(ModelModel $modelModel,  ModelRepository $modelRepository)
    {
        $this->_modelModel = $modelModel;
        $this->_modelRepository = $modelRepository;
    }

    public function getAllById(int $id): array
    {
        return array_map(
            function (ModelPersistence $modelPersistence){
                return $this->_modelModel->toDomain($modelPersistence);
            },
            $this->_modelRepository->getModelsByBrand($id)
        );
    }
}
