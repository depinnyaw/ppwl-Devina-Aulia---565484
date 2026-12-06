<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ContactController;
use App\Http\Controllers\ContactAdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectGalleryController;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\CategoryController;

// Halaman utama
Route::get('/', [PortfolioController::class, 'home'])
    ->name('home');

// Halaman About
Route::get('/about', function () {
    return view('about');
})->name('about');

// Halaman informasi
Route::get('/experience', [PortfolioController::class, 'experience'])
    ->name('experience');

Route::get('/education', [PortfolioController::class, 'education'])
    ->name('education');

// Portfolio publik
Route::get('/projects', [PortfolioController::class, 'projects'])
    ->name('projects');

Route::get('/projects/{slug}', [ProjectController::class, 'publicShow'])
    ->name('projects.public.show');

// Contact
Route::get('/contact', [ContactController::class, 'create'])
    ->name('contact');

Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('contact.store');

// Dashboard pengguna
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Pengelolaan project hanya untuk admin
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/post/dashboard', [DashboardController::class, 'index'])
        ->name('post.dashboard');
     Route::post('/post/dashboard/clear-cache', [DashboardController::class, 'clearCache'])
        ->name('post.dashboard.clear-cache');

    // Admin Contacts
    Route::get('/post/contacts', [ContactAdminController::class, 'index'])
        ->name('post.contacts.index');

    Route::get('/post/contacts/{id}', [ContactAdminController::class, 'show'])
        ->name('post.contacts.show');

    Route::resource('/post/skills', SkillController::class);

    // Gallery project
    Route::post('/post/projects/{project}/gallery', [ProjectGalleryController::class, 'store'])
        ->name('projects.gallery.store');

    Route::delete('/post/projects/{project}/gallery/{image}', [ProjectGalleryController::class, 'destroy'])
        ->name('projects.gallery.destroy');

    Route::put('/post/projects/{project}/gallery/{image}/caption', [ProjectGalleryController::class, 'updateCaption'])
        ->name('projects.gallery.updateCaption');

    // Trash project
    Route::get('/post/projects/trash', [ProjectController::class, 'trash'])
        ->name('projects.trash');

    Route::patch('/post/projects/{id}/restore', [ProjectController::class, 'restore'])
        ->name('projects.restore');

    Route::delete('/post/projects/{id}/force-delete', [ProjectController::class, 'forceDelete'])
        ->name('projects.forceDelete');

    // CRUD project
    Route::resource('/post/projects', ProjectController::class);

    //Category 
     Route::resource('/post/categories', CategoryController::class)
        ->only(['index', 'edit', 'update']);
});

// Profil pengguna yang sudah login
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    Route::get('/post/profile-saya', [ProfileController::class, 'profileSaya'])
        ->name('profile.saya');
});

// Authentication
require __DIR__.'/auth.php';
