<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\About;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AboutController extends Controller
{
    /**
     * Display the about page (single data)
     */
    public function index()
    {
        $about = About::first();
        return view('admin.about.index', compact('about'));
    }

    /**
     * Update the about information
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        $about = About::first();

        if (!$about) {
            $about = new About();
        }

        // Handle photo upload
        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($about->photo) {
                Storage::disk('public')->delete($about->photo);
            }
            
            $validated['photo'] = $request->file('photo')->store('about', 'public');
        }

        $about->fill($validated);
        $about->save();

        return redirect()->route('admin.about.index')
            ->with('success', 'About information updated successfully!');
    }
}