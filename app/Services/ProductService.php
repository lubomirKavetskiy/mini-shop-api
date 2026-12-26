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
}
