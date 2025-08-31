<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Badge;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BadgeController extends Controller
{
    public function index()
    {
        $badges = Badge::all();
        return view('admin.badges.index', compact('badges'));
    }

    public function create()
    {
        return view('admin.badges.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('badges', 'name')],
            'cost' => ['required', 'integer', 'min:0'],
            'image' => ['required', 'image', 'mimes:png,jpg,jpeg', 'max:2048'],
        ]);

        $imagePath = $request->file('image')->store('images/badges', 'public');

        Badge::create([
            'name' => $validated['name'],
            'cost' => $validated['cost'],
            'image_path' => $imagePath,
        ]);

        return redirect()->route('admin.badges.index')->with('success', 'Badge created successfully!');
    }

    public function edit(Badge $badge)
    {
        return view('admin.badges.edit', compact('badge'));
    }

    public function update(Request $request, Badge $badge)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('badges', 'name')->ignore($badge->id)],
            'cost' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:png,jpg,jpeg', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            // Delete old image
            if ($badge->image_path) {
                Storage::disk('public')->delete($badge->image_path);
            }
            $imagePath = $request->file('image')->store('images/badges', 'public');
        } else {
            $imagePath = $badge->image_path;
        }

        $badge->update([
            'name' => $validated['name'],
            'cost' => $validated['cost'],
            'image_path' => $imagePath,
        ]);

        return redirect()->route('admin.badges.index')->with('success', 'Badge updated successfully!');
    }

    public function destroy(Badge $badge)
    {
        if ($badge->image_path) {
            Storage::disk('public')->delete($badge->image_path);
        }
        $badge->delete();

        return back()->with('success', 'Badge deleted successfully!');
    }
}