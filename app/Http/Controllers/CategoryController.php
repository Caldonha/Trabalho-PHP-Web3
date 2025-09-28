<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use App\Services\CategoryServices;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function __construct(public CategoryServices $categoryServices){}

    public function index()
    {
        $categories = $this->categoryServices->index();
        return view('app.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('app.categories.create');
    }

    public function store(CategoryRequest $request)
    {
        $data = $request->validated();
        $this->categoryServices->store($data);
        return redirect()->route('categories.create')->with('success', 'Categoria criada com sucesso!');
    }

    public function show(Category $category)
    {
        $this->authorizeOwnership($category);
        return view('app.categories.show', compact('category'));
    }

    public function edit(Category $category)
    {
        $this->authorizeOwnership($category);
        return view('app.categories.edit', compact('category'));
    }

    public function update(CategoryRequest $request, Category $category)
    {
        $this->authorizeOwnership($category);
        $data = $request->validated();
        $this->categoryServices->update($category, $data);
        return redirect()->route('categories.index')->with('success', 'Categoria atualizada com sucesso!');
    }

    public function destroy(Category $category)
    {
        $this->authorizeOwnership($category);
        $this->categoryServices->destroy($category);
        return redirect()->route('categories.index')->with('success', 'Categoria excluída com sucesso!');
    }

    private function authorizeOwnership(Category $category): void
    {
        if ($category->user_id !== auth()->id()) {
            abort(403);
        }
    }
}
