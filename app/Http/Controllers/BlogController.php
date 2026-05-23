<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\BlogCategory;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {

        $categories = BlogCategory::with('children')
            ->whereNull('parent_id')
            ->orderBy('name')
            ->get();

        return view('blog.index', compact('blogs', 'categories'));
    }
}
