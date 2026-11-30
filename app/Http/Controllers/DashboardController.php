<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Category;
use App\Models\Technology;
use App\Models\Skill;
use App\Models\Contact;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function index()
    {
        return view('post.dashboard.index', [
            'totalProjects' => Project::count(),
            'publishedProjects' => Project::where('status', 'published')->count(),
            'draftProjects' => Project::where('status', 'draft')->count(),

            'totalContacts' => Contact::count(),
            'unreadContacts' => Contact::where('is_read', false)->count(),

            'totalCategories' => Category::count(),
            'totalTechnologies' => Technology::count(),
            'totalSkills' => Skill::count(),
            'topSkills' => Skill::latest()->take(5)->get(),
            'categories' => Category::withCount('projects')->get(),
            'latestProjects' => Project::with('category')
                ->latest()
                ->take(5)
                ->get(),

            // Cache dan Queue Status
            'cacheDriver' => config('cache.default'),

            'cacheStatus' => [
                'featured' => Cache::has('portfolio.featured'),
                'skills' => Cache::has('portfolio.skills'),
                'categories' => Cache::has('portfolio.categories'),
                'experiences' => Cache::has('portfolio.experiences'),
                'educations' => Cache::has('portfolio.educations'),
            ],

            'pendingJobs' => DB::table('jobs')->count(),
            'failedJobs' => DB::table('failed_jobs')->count(),
        ]);
    }

    

public function clearCache()
{
    Cache::forget('portfolio.featured');
    Cache::forget('portfolio.skills');
    Cache::forget('portfolio.categories');
    Cache::forget('portfolio.experiences');
    Cache::forget('portfolio.educations');

    return back()->with('success', 'Cache portfolio berhasil dibersihkan!');
}

}