<?php

namespace App\Services;

use App\Models\Product;

class ProductServices
{
    public function __construct(public Product $product) {}

    public function index()
    {
        return $this->product
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);
    }

    public function store(array $data)
    {
        $data['user_id'] = auth()->id();
        // normalizar checkbox active e quantity ausente
        $data['active'] = isset($data['active']) ? (bool)$data['active'] : false;
        $data['quantity'] = isset($data['quantity']) ? (int)$data['quantity'] : 0;
        return $this->product->create($data);
    }

    public function findOrFailForUser(int $id): Product
    {
        return $this->product->where('user_id', auth()->id())->findOrFail($id);
    }

    public function update(Product $product, array $data): Product
    {
        if ($product->user_id !== auth()->id()) {
            abort(403);
        }

        $data['active'] = isset($data['active']) ? (bool)$data['active'] : false;
        if (isset($data['quantity'])) {
            $data['quantity'] = (int)$data['quantity'];
        }

        $product->update($data);
        return $product;
    }

    public function destroy(Product $product): void
    {
        if ($product->user_id !== auth()->id()) {
            abort(403);
        }
        $product->delete();
    }
}