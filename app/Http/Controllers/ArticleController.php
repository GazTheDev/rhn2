<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $query = Article::where('is_published', true)
                        ->with('category', 'user')
                        ->latest('published_at');

        if ($request->has('category') && $request->category != '') {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->has('search') && $request->search != '') {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('body', 'like', '%' . $request->search . '%');
            });
        }

        $articles = $query->paginate(9);
        $categories = Category::has('articles')->get();

        return view('articles.index', compact('articles', 'categories'));
    }

    public function show(string $slug)
    {
        $article = Article::where('slug', $slug)
                          ->where('is_published', true)
                          ->with('category', 'user')
                          ->firstOrFail();

        // Eager load the comments, their associated users, and the users' badges.
        // This prevents the N+1 query issue and makes the badges available in your view.
        $article->load('comments.user.badges');

        $relatedArticles = Article::where('category_id', $article->category_id)
                                  ->where('id', '!=', $article->id)
                                  ->where('is_published', true)
                                  ->inRandomOrder()
                                  ->take(3)
                                  ->get();

        return view('articles.show', compact('article', 'relatedArticles'));
    }
}