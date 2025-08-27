<?php

namespace App\Layers\Presentation\View\Car;

use App\App;
use Illuminate\Support\Arr;
use App\Layers\Domain\Car\Entity\ModelDomain;

class ModelView
{
    public const MODEL_ID   = 'model_id';
    public const MODEL_NAME   = 'model_name';

    public function __construct()
    {
    }

    public function toInstance(ModelDomain $model): array
    {
        return [
            self::MODEL_ID   => $model->getModelId(),
            self::MODEL_NAME   => $model->getModelName(),
        ];
    }

    public function toArray(array $models): array
    {
        return Arr::map($models, function (ModelDomain $value, string $key) {
            return $this->toInstance($value) ;
        });
    }

}
