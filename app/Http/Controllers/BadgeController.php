<?php
namespace App\Http\Controllers;

use App\Models\Badge;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BadgeController extends Controller
{
    public function index()
    {
        $badges = Badge::all();
        $user = Auth::user();
        
        return view('badges.index', compact('badges', 'user'));
    }

    public function buy(Request $request, Badge $badge)
    {
        $user = Auth::user();

        // Check if the user has enough points
        if ($user->points < $badge->cost) {
            return back()->with('error', 'You do not have enough points to buy this badge.');
        }

        // Check if the user already owns the badge
        if ($user->badges()->where('badge_id', $badge->id)->exists()) {
            return back()->with('error', 'You already own this badge.');
        }

        // Deduct points and attach the badge to the user
        $user->points -= $badge->cost;
        $user->save();
        $user->badges()->attach($badge->id);

        return back()->with('success', 'Badge purchased successfully!');
    }
}