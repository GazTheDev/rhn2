<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Show the user's dashboard with their badges.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Get the authenticated user and eager load their 'badges' relationship.
        $user = Auth::user()->load('badges');

        // Pass the user variable to the 'dashboard' view.
        return view('dashboard', compact('user'));
    }
}
