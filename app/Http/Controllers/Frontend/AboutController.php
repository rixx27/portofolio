<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\About;
use Illuminate\Support\Facades\Log;

class AboutController extends Controller
{
    /**
     * Display the About section.
     */
    public function index()
    {
        $about = About::first();
        Log::info('About photo URL:', ['photo_url' => $about?->photo_url]);
        return view('frontend.layouts.home', compact('about'));
    }
}
