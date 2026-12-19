<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('books')->orderBy('name')->get();
        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:60|unique:categories,name',
        ]);
        Category::create($data);

        return redirect()->route('categories.index')
            ->with('success', 'Category added.');
    }

    public function destroy(Category $category)
    {
        // books keep existing: the foreign key sets their category to null
        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'Category deleted. Its books are now uncategorized.');
    }
}
