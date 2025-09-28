<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Product;
use App\Models\Category;
use App\Services\ProductServices;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(public ProductServices $productServices) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = $this->productServices->index();
        return view('app.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::where('user_id', auth()->id())
            ->where('active', true)
            ->orderBy('title')
            ->get();
        return view('app.products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductRequest $request)
    {
        $data = $request->validated();
        $this->productServices->store($data);
        return redirect()->route('products.create')->with('success', 'Produto criado com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        $this->authorizeOwnership($product);
        return view('app.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $this->authorizeOwnership($product);
        $categories = Category::where('user_id', auth()->id())
            ->where('active', true)
            ->orderBy('title')
            ->get();
        return view('app.products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProductRequest $request, Product $product)
    {
        $this->authorizeOwnership($product);
        $data = $request->validated();
        $this->productServices->update($product, $data);
        return redirect()->route('products.index')->with('success', 'Produto atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $this->authorizeOwnership($product);
        $this->productServices->destroy($product);
        return redirect()->route('products.index')->with('success', 'Produto excluído com sucesso!');
    }

    private function authorizeOwnership(Product $product): void
    {
        if ($product->user_id !== auth()->id()) {
            abort(403);
        }
    }
}
