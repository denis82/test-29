<?php

namespace App\Layers\Presentation\Controllers\Car\Api;

use App\Layers\Presentation\View\Car\BrandView;
use App\Layers\UseCase\Car\GetAllBrandsUseCase;
use App\Layers\Presentation\Controllers\Controller;


class BrandIndexController extends Controller
{
    private BrandView $_brandView;
    private GetAllBrandsUseCase $_getAllBrandsUseCase;

    public function __construct(
        BrandView $brandView,
        GetAllBrandsUseCase $getAllBrandsUseCase)
    {
        $this->_brandView = $brandView;
         $this->_getAllBrandsUseCase = $getAllBrandsUseCase;
    }

    public function index(): \Illuminate\Http\JsonResponse
    {
        $brands = $this->_brandView->toArray(
            $this->_getAllBrandsUseCase->getAll()
        );
        return response()->json(['data' => $brands]);
    }
}
