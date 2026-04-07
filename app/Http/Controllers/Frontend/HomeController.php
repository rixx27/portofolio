<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Education;
use App\Models\Skill;
use App\Models\ContactLink;
use App\Models\About;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $profile = Profile::first();
        $projects = Project::featured()->ordered()->take(6)->get();
        $skills = Skill::orderBy('order')->get();
        $educations = Education::ordered()->get();
        $contactLinks = ContactLink::where('is_active', true)->get();
// $about = About::first(); // Removed per user request
        
        return view('frontend.layouts.home', compact('profile', 'projects', 'skills', 'educations', 'contactLinks', 'about'));
    }

    public function about()
    {
        $profile = Profile::first();
        $skills = Skill::orderBy('category')->orderBy('order')->get();
        
        return view('frontend.about', compact('profile', 'skills'));
    }

    public function skills()
    {
        $skills = Skill::orderBy('category')->orderBy('order')->get();
        $skillsByCategory = $skills->groupBy('category');
        
        return view('frontend.skills', compact('skillsByCategory'));
    }

    public function education()
    {
        $educations = Education::ordered()->get();
        
        return view('frontend.education', compact('educations'));
    }

    public function contact()
    {
        $contactLinks = ContactLink::where('is_active', true)->get();
        
        return view('frontend.contact', compact('contactLinks'));
    }
}