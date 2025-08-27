<?php

namespace App\Layers\Persistence\Action\Car;

use App\Layers\Persistence\Model\Car\ModelModel;
use App\Layers\Domain\Car\GetAllModelsInterface;
use App\Layers\Persistence\Entity\Car\ModelPersistence;
use App\Layers\Persistence\Repository\Car\ModelRepository;

class GetAllModelsAction implements GetAllModelsInterface
{
    private ModelModel $_ModelModel;
    private ModelRepository $_ModelRepository;

    public function __construct(ModelModel $ModelModel,  ModelRepository $ModelRepository)
    {
        $this->_ModelModel = $ModelModel;
        $this->_ModelRepository = $ModelRepository;
    }

    public function getAll(): array
    {
        return array_map(
            function (ModelPersistence $ModelPersistence){
                return $this->_ModelModel->toDomain($ModelPersistence);
            },
            $this->_ModelRepository->getModels()
        );
    }
}
