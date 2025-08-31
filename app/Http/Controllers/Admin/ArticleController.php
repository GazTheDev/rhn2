<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::with('category', 'user')->latest()->paginate(10);
        return view('admin.articles.index', compact('articles'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.articles.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'excerpt' => 'nullable|string',
            'body' => 'required|string',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('articles', 'public');
        }

        // Server-side workaround to convert plain text to HTML paragraphs
        $bodyContent = trim($request->body); // trim whitespace
        $bodyContent = '<p>' . preg_replace('/(\r\n|\n|\r){2,}/', '</p><p>', $bodyContent) . '</p>';

        Article::create([
            'user_id' => Auth::id(),
            'category_id' => $request->category_id,
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'image' => $imagePath,
            'excerpt' => $request->excerpt,
            'body' => $bodyContent,
            'is_published' => $request->has('is_published') ? true : false,
            'published_at' => $request->has('is_published') ? now() : null,
        ]);

        return redirect()->route('admin.articles.index')->with('success', 'Article created successfully.');
    }

    public function edit(Article $article)
    {
        $categories = Category::all();
        return view('admin.articles.edit', compact('article', 'categories'));
    }

    public function update(Request $request, Article $article)
    {
        // Validate the incoming request data
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'excerpt' => 'nullable|string',
            'body' => 'required|string',
        ]);

        // Initialize imagePath with the existing image
        $imagePath = $article->image;

        // Handle image upload or removal
        if ($request->hasFile('image')) {
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('image')->store('articles', 'public');
        } elseif ($request->boolean('remove_image')) {
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = null;
        }

        // Determine the new publication status from the checkbox
        $isPublished = $request->has('is_published');

        // Handle the published_at timestamp
        if ($isPublished && is_null($article->published_at)) {
            $publishedAt = now();
        } elseif (!$isPublished) {
            $publishedAt = null;
        } else {
            $publishedAt = $article->published_at;
        }

        // Server-side workaround to convert plain text to HTML paragraphs
        $bodyContent = trim($request->body);
        $bodyContent = '<p>' . preg_replace('/(\r\n|\n|\r){2,}/', '</p><p>', $bodyContent) . '</p>';

        // Update the article with the new data
        $article->update([
            'category_id' => $request->category_id,
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'image' => $imagePath,
            'excerpt' => $request->excerpt,
            'body' => $bodyContent,
            'is_published' => $isPublished,
            'published_at' => $publishedAt,
        ]);

        // Redirect the user back to the article list with a success message
        return redirect()->route('admin.articles.index')->with('success', 'Article updated successfully.');
    }

    public function destroy(Article $article)
    {
        if ($article->image) {
            Storage::disk('public')->delete($article->image);
        }
        $article->delete();
        return redirect()->route('admin.articles.index')->with('success', 'Article deleted successfully.');
    }
}