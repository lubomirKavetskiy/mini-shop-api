<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

use App\Models\Product;
use App\Services\ProductService;



class ProductController extends Controller
{
    public function __construct(
        private readonly ProductService $productService
    ) {}

    public function index(): JsonResponse
    {
        return response()->json(
            $this->productService->getAll(), 200
        );
    }

    public function show(int $id): JsonResponse
    {
        $product = $this->productService->getById($id);

        if (!$product) {
            return response()->json([
                'message' => 'Product not found',
            ], 404);
        }

        return response()->json($product, 200);
    }

    public function store(Request $request): JsonResponse
    {
        $product = $this->productService->create(
            $request->only(['name', 'description', 'price', 'stoke'])
        );

        return response()->json($product, 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $product = $this->productService->getById($id);

        if(!$product) {
            return response()-> json(
                ['message' => "Product not found"], 404
            );
        }

        $updatedProduct = $this->productService->update(
            $product,
            $request->only(['name', 'description', 'price', 'stoke'])
        );

        return response() -> json($updatedProduct, 200);
    }

    public function destroy(int $d): Response
    {
        $product = $this->productService->getById($id);

        if(!$product) {
            return response()-> json(
                ['message' => "Product not found"], 404
            );
        }

        if(!$this->productService->delete($product)) {
            return response()->json([
                'message' => 'Failed to delete product'
            ], 500);
        }

        return response()->noContent(204);
    }
}
