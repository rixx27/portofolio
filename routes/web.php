<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\{
    DashboardController,
    ProfileController,
    ProjectController,
    SkillController,
    EducationController,
    ContactLinkController
};

/*
|--------------------------------------------------------------------------
| Frontend Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    $profile = \App\Models\Profile::first();
    $projects = \App\Models\Project::latest()->get();
    $skills = \App\Models\Skill::all();
    $educations = \App\Models\Education::orderBy('start_year', 'desc')->get();
    $contactLinks = \App\Models\ContactLink::where('is_active', true)->get();
    $about = \App\Models\About::first(); // Fetch About data

    return view('frontend.layouts.home', compact(
        'profile',
        'projects',
        'skills',
        'educations',
        'contactLinks',
        'about'
    ));
})->name('home');

/*
|--------------------------------------------------------------------------
| Admin Routes (Auth Required)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Profile / About (single row)
    Route::get('/profile', [ProfileController::class, 'index'])
        ->name('profile.index');

    Route::get('profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');

    // Projects
    Route::resource('projects', ProjectController::class)->except('show');

    // Skills
    Route::resource('skills', SkillController::class)->except('show');

    // Educations
    Route::resource('educations', EducationController::class)->except('show');

    // Contact Links
    Route::resource('contacts', ContactLinkController::class)->except('show');
});

/*
|--------------------------------------------------------------------------
| Auth Routes (Laravel Breeze)
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';
