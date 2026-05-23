<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        // Paginated rows for the table — eager-load parent for the Parent column
        $categories = BlogCategory::with('parent')
            ->orderBy('name')
            ->paginate(5);

        // Full list for the Parent dropdown in the modal (not paginated)
        $allCategories = BlogCategory::orderBy('name')->get();

        return view('admin.category.index', compact('categories', 'allCategories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:255|unique:blog_categories,name',
            'parent_id' => 'nullable|exists:blog_categories,id',
        ]);

        // Empty string from the form → NULL (means "None")
        $data['parent_id'] = $data['parent_id'] ?: null;

        BlogCategory::create($data);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category created successfully.');
    }

    public function update(Request $request, BlogCategory $category)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:255|unique:blog_categories,name,' . $category->id,
            'parent_id' => 'nullable|exists:blog_categories,id',
        ]);

        $data['parent_id'] = $data['parent_id'] ?: null;

        // Guard: a category cannot be its own parent
        if ((int) ($data['parent_id'] ?? 0) === $category->id) {
            return back()
                ->withErrors(['parent_id' => 'A category cannot be its own parent.'])
                ->withInput();
        }

        $category->update($data);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category updated successfully.');
    }

    public function destroy(BlogCategory $category)
    {
        $category->delete(); // children cascade per your migration (onDelete cascade)

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category deleted successfully.');
    }
}