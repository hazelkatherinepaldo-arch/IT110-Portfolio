<?php

use App\Http\Controllers\ProjectController;
use App\Models\Project;
use Illuminate\Support\Facades\Route;

// Public Homepage
Route::get('/', function () {
    return inertia('Welcome', [
        'projects' => Project::latest()->get(),
    ]);
})->name('home');

// Protected Routes
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return inertia('Dashboard', [
            'totalProjects' => Project::count(),

            'webProjects' => Project::where(
                'category',
                'Web Development'
            )->count(),

            'gameProjects' => Project::where(
                'category',
                'Game Development'
            )->count(),

            'recentProjects' => Project::latest()
                ->take(5)
                ->get(),
        ]);
    })->name('dashboard');

    // Project Management - Portfolio Owner Only
    Route::middleware('portfolio.owner')->group(function () {
        Route::resource('projects', ProjectController::class);
    });

});

require __DIR__.'/settings.php';
