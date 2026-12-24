<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    private array $products = [
        [
            'id' => 1,
            'name' => 'mackBook Pro',
            'price' => 1999
        ],
        [
            'id' => 2,
            'name' => 'iPhone',
            'price' => 999
        ]
    ];

    public function index(): JsonResponse
    {
         return response()->json($this->products);
    }

    public function show(int $id): JsonResponse
    {
        foreach ($this->products as $product) {
            if($product['id'] === $id) {
                return response()->json($product);
            }
        }

        return response()->json([
            'message' => 'Product not found'
        ], 404);
    }
}
