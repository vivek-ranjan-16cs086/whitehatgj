<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ApiResponse;
use App\Http\Controllers\StorefrontController as StorefrontActions;
use App\Models\Scheme;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StorefrontController extends Controller
{
    public function __construct(private StorefrontActions $actions) {}

    public function home(): JsonResponse
    {
        return ApiResponse::fromStorefront($this->actions->home());
    }

    public function categories(): JsonResponse
    {
        return ApiResponse::fromStorefront($this->actions->categories());
    }

    public function offers(): JsonResponse
    {
        return ApiResponse::fromStorefront($this->actions->offers());
    }

    public function stores(Request $request): JsonResponse
    {
        return ApiResponse::fromStorefront($this->actions->stores($request));
    }

    public function schemes(): JsonResponse
    {
        return ApiResponse::fromStorefront($this->actions->schemes());
    }

    public function scheme(Request $request, Scheme $scheme): JsonResponse
    {
        return ApiResponse::fromStorefront($this->actions->scheme($request, $scheme));
    }

    public function enquire(Request $request): JsonResponse
    {
        return ApiResponse::fromStorefront($this->actions->enquire($request));
    }

    public function subscribe(Request $request): JsonResponse
    {
        return ApiResponse::fromStorefront($this->actions->subscribe($request));
    }

    public function exchange(Request $request): JsonResponse
    {
        return ApiResponse::fromStorefront($this->actions->exchange($request));
    }
}
