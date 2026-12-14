<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class CategoryController extends Controller
{
    public function index()
    {
        return Inertia::render('Categories', [
            'categories' => Category::withCount('products')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name'],
        ], [
            'name.required' => 'Le nom de la catégorie est obligatoire.',
            'name.max'      => 'Le nom ne doit pas dépasser 100 caractères.',
            'name.unique'   => 'Cette catégorie existe déjà.',
        ]);

        Category::create($data);

        return back();
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'name')->ignore($category->id),
            ],
        ], [
            'name.required' => 'Le nom de la catégorie est obligatoire.',
            'name.max'      => 'Le nom ne doit pas dépasser 100 caractères.',
            'name.unique'   => 'Cette catégorie existe déjà.',
        ]);

        $category->update($data);

        return back();
    }

    public function destroy(Category $category)
    {
        // Une catégorie utilisée par des produits ne peut pas être supprimée
        if ($category->products()->exists()) {
            return back()->withErrors([
                'delete' => "Impossible de supprimer « {$category->name} » : des produits utilisent encore cette catégorie.",
            ]);
        }

        $category->delete();

        return back();
    }
}