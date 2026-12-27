<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;

class ProductService
{
   public function getAll(): Collection
   {
        return Product::all();
   }

   public function getById(int $id): ?Product
   {
        return Product::find($id);
   }

   public function create(array $data): Product
   {
    return Product::create($data);
   }

   public function update(Product $product, array $data): Product
   {
    $product->update($data);

    return $product;
   }

   public function delete(Product $product) {
    return $product->delete() === true;
   }
}
