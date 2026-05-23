<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\BlogTag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    //  Index 

    public function index()
    {
        $blogs = Blog::with(['category', 'tags'])
            ->latest()
            ->paginate(5);
        $categories = BlogCategory::with('children')
            ->whereNull('parent_id')
            ->orderBy('name')
            ->get();

        return view('admin.blogs.index', compact('blogs', 'categories'));
    }

    //  Create 

    public function create()
    {
        $categories = BlogCategory::orderBy('name')->get();
        $tags       = BlogTag::orderBy('name')->get();

        return view('admin.blogs.create', compact('categories', 'tags'));
    }

    //  Store ─

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'             => 'required|string|max:255',
            'slug'              => 'nullable|string|max:255|unique:blogs,slug',
            'short_description' => 'nullable|string',
            'content'           => 'nullable|string',
            'status'            => 'required|in:published,draft,archived',
            'type'              => 'required|in:free,premium',
            'blog_category_id'  => 'nullable|exists:blog_categories,id',
            'meta_description'  => 'nullable|string|max:500',
            'featured_image'    => 'nullable|image|max:2048',
            'tags'              => 'nullable|array',
            'tags.*'            => 'exists:blog_tags,id',
        ]);
        $data['user_id'] = Auth::id();


        // Handle image upload
        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $request->file('featured_image')
                ->store('blogs', 'public');
        }

        // $data['user_id'] = Auth::id();

        $blog = Blog::create($data);

        if ($request->filled('tags')) {
            $blog->tags()->sync($request->tags);
        }

        return redirect()->route('admin.blogs.index')
            ->with('success', 'Blog created successfully.');
    }

    //  Show 

    public function show(Blog $blog)
    {
        $blog->load(['category', 'tags', 'author']);

        $related = Blog::where('blog_category_id', $blog->blog_category_id)
            ->where('id', '!=', $blog->id)
            ->latest()
            ->take(3)
            ->get();

        return view('admin.blogs.show', compact('blog', 'related'));
    }

    //  Edit 

    public function edit(Blog $blog)
    {
        $categories = BlogCategory::with('children')
            ->whereNull('parent_id')
            ->orderBy('name')
            ->get();
        $tags       = BlogTag::orderBy('name')->get();

        return view('admin.blogs.edit', compact('blog', 'categories', 'tags'));
    }

    // Update

    public function update(Request $request, Blog $blog)
    {
        $data = $request->validate([
            'title'             => 'required|string|max:255',
            'slug'              => 'nullable|string|max:255|unique:blogs,slug,' . $blog->id,
            'short_description' => 'nullable|string',
            'content'           => 'nullable|string',
            'status'            => 'required|in:published,draft,archived',
            'type'              => 'required|in:free,premium',
            'blog_category_id'  => 'nullable|exists:blog_categories,id',
            'meta_description'  => 'nullable|string|max:500',
            'featured_image'    => 'nullable|image|max:2048',
            'tags'              => 'nullable|array',
            'tags.*'            => 'exists:blog_tags,id',
        ]);

        // Handle image replacement
        if ($request->hasFile('featured_image')) {
            if ($blog->featured_image) {
                Storage::disk('public')->delete($blog->featured_image);
            }
            $data['featured_image'] = $request->file('featured_image')
                ->store('blogs', 'public');
        }

        $blog->update($data);
        $blog->tags()->sync($request->tags ?? []);

        return redirect()->route('admin.blogs.index')
            ->with('success', 'Blog updated successfully.');
    }

    //  Destroy ─

    public function destroy(Blog $blog)
    {
        if ($blog->featured_image) {
            Storage::disk('public')->delete($blog->featured_image);
        }

        $blog->tags()->detach();
        $blog->delete();

        return redirect()->route('admin.blogs.index')
            ->with('success', 'Blog deleted successfully.');
    }
    public function changeStatus(Blog $blog)
    {
        $blog->status = $blog->status === 'published'
            ? 'draft'
            : 'published';

        $blog->save();

        return back()->with('success', 'Blog status updated successfully.');
    }
}
