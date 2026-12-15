<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ApiResponse;
use App\Http\Controllers\GopinathAlankarCatalogueController as StorefrontActions;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CatalogueController extends Controller
{
    public function __construct(private StorefrontActions $actions) {}

    public function __invoke(Request $request): JsonResponse
    {
        return ApiResponse::fromStorefront($this->actions->__invoke($request));
    }

    public function productDetails(Product $product): JsonResponse
    {
        return ApiResponse::fromStorefront($this->actions->productDetails($product));
    }

    public function goldRate(): JsonResponse
    {
        return ApiResponse::fromStorefront($this->actions->goldRate());
    }
}
