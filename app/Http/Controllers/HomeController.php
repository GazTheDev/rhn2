<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $latestArticles = Article::where('is_published', true)
                                ->with('category', 'user')
                                ->latest('published_at')
                                ->take(5)
                                ->get();

        $featuredArticles = Article::where('is_published', true)
                                ->with('category', 'user')
                                ->inRandomOrder()
                                ->take(3)
                                ->get();

        $categories = Category::has('articles')->get();

        return view('home', compact('latestArticles', 'featuredArticles', 'categories'));
    }
}