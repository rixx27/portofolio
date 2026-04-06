<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    /**
     * Display the profile page (single data for About section)
     */
    public function index()
    {
        $profile = Profile::first();
        return view('admin.profile.index', compact('profile'));
    }

    /**
     * Show the form for editing the profile.
     */
    public function edit()
    {
        $profile = Profile::first();
        return view('admin.profile.edit', compact('profile'));
    }

    /**
     * Update the profile information.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'description' => 'required|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'cv_file' => 'nullable|file|mimes:pdf|max:5120'
        ]);

        $profile = Profile::firstOrCreate([]);

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('profiles', 'public');
            $profile->photo = $photoPath;
        }

        $profile->fill($validated);
        $profile->save();

        $about = \App\Models\About::firstOrCreate([]);
        $about->name = $profile->name;
        $about->description = $profile->description;
        $about->photo = $profile->photo;
        $about->save();

        return redirect()->route('admin.profile.edit')->with('success', 'Profile updated successfully.');
    }
}