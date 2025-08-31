<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function show(string $slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $articles = $category->articles()->where('is_published', true)->with('user')->latest('published_at')->paginate(9);
        $categories = Category::has('articles')->get(); // For sidebar

        return view('categories.show', compact('category', 'articles', 'categories'));
    }
}