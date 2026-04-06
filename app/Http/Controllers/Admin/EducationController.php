<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Education;
use Illuminate\Http\Request;

class EducationController extends Controller
{
    public function index()
    {
        $educations = Education::latest()->paginate(10);
        return view('admin.educations.index', compact('educations'));
    }

    public function create()
    {
        $levels = Education::getLevels();
        return view('admin.educations.create', compact('levels'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'institution' => 'required|string|max:255',
            'degree' => 'required|string|max:255',
            'major' => 'nullable|string|max:255',
            'year_start' => 'required|string|max:4',
            'year_end' => 'nullable|string|max:4',
            'description' => 'nullable|string',
            'order' => 'nullable|integer'
        ]);

        Education::create($validated);

        return redirect()->route('admin.educations.index')
            ->with('success', 'Education created successfully!');
    }

    public function edit(Education $education)
    {
        $levels = Education::getLevels();
        return view('admin.educations.edit', compact('education', 'levels'));
    }

    public function update(Request $request, Education $education)
    {
        $validated = $request->validate([
            'institution' => 'required|string|max:255',
            'degree' => 'required|string|max:255',
            'major' => 'nullable|string|max:255',
            'year_start' => 'required|string|max:4',
            'year_end' => 'nullable|string|max:4',
            'description' => 'nullable|string',
            'order' => 'nullable|integer'
        ]);

        $education->update($validated);

        return redirect()->route('admin.educations.index')
            ->with('success', 'Education updated successfully!');
    }

    public function destroy(Education $education)
    {
        $education->delete();

        return redirect()->route('admin.educations.index')
            ->with('success', 'Education deleted successfully!');
    }
}