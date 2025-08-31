<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment; // Added this missing import
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request, Article $article)
    {
        // Require authentication to post a comment
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'You must be logged in to comment.');
        }

        $request->validate([
            'body' => 'required|string|min:3|max:500',
        ]);

        // Create the comment and immediately get the created model instance
        $comment = $article->comments()->create([
            'user_id' => Auth::id(),
            'body' => $request->body,
            'points_awarded' => 10, // Assign the points directly here
        ]);
    
        // Award points to the user by using the comment's user relationship
        $user = $comment->user;
        $user->points += $comment->points_awarded;
        $user->save();

        // Updated the success message to include the points awarded
        return back()->with('success', 'Comment posted successfully! You earned ' . $comment->points_awarded . ' points!');
    }
}
