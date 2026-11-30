<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use App\Models\Project;
use App\Models\Category;
use App\Models\Technology;
use App\Models\Skill;

class PortfolioController extends Controller
{
    public function home()
    {
        $featured = Cache::remember('portfolio.featured', 1800, fn () =>
            Project::with('category')
                ->where('status', 'published')
                ->where('is_featured', true)
                ->latest()
                ->take(6)
                ->get()
        );

        $skills = Cache::remember('portfolio.skills', 3600, fn () =>
            Skill::orderBy('name')->get()
        );

        return view('home', compact('featured', 'skills'));
    }

    public function projects(Request $request)
    {
        $query = Project::with(['category', 'technologies'])
            ->where('status', 'published')

            // Search berdasarkan judul dan deskripsi
            ->when($request->search, fn ($q, $s) =>
                $q->where(function ($w) use ($s) {
                    $w->where('title', 'like', "%{$s}%")
                      ->orWhere('short_description', 'like', "%{$s}%")
                      ->orWhere('description', 'like', "%{$s}%");
                })
            )

            // Filter kategori
            ->when($request->category, fn ($q, $c) =>
                $q->whereHas('category', fn ($w) =>
                    $w->where('slug', $c)
                )
            )

            // Filter technology
            ->when($request->technology, fn ($q, $t) =>
                $q->whereHas('technologies', fn ($w) =>
                    $w->where('slug', $t)
                )
            );

        // Sorting
        switch ($request->query('sort')) {
            case 'terlama':
                $query->oldest();
                break;

            case 'az':
                $query->orderBy('title');
                break;

            case 'tanggal_terbaru':
                $query->orderByRaw('project_date IS NULL')
                      ->orderBy('project_date', 'desc');
                break;

            case 'tanggal_terlama':
                $query->orderByRaw('project_date IS NULL')
                      ->orderBy('project_date', 'asc');
                break;

            default:
                $query->latest();
        }

        // Pagination
        $projects = $query->paginate(9)->withQueryString();

        // Cache kategori (modul halaman 8)
        $categories = Cache::remember('portfolio.categories', 3600, fn () =>
            Category::orderBy('name')->get()
        );

        // Technology tetap dinamis
        $technologies = Technology::orderBy('name')->get();

        $totalResults = $projects->total();

        return view('projects', compact(
            'projects',
            'categories',
            'technologies',
            'totalResults'
        ));
    }


public function experience()
{
    $experiences = Cache::remember('portfolio.experiences', 3600, fn () => [
        [
            'category' => 'Organization',
            'title' => 'Humas & Media — UKM Taekwondo UGM',
            'period' => '2026 – Sekarang',
            'description' => 'Berkontribusi dalam kegiatan publikasi dan media, termasuk pembuatan desain visual untuk kebutuhan organisasi.',
        ],
        [
            'category' => 'Organization',
            'title' => 'Dokumentasi Desain eDiting (DDD) — UGMTC',
            'period' => '2026',
            'description' => 'Berkontribusi dalam pengerjaan desain untuk kebutuhan dokumentasi dan publikasi kegiatan.',
        ],
    ]);

    return view('experience', compact('experiences'));
}

public function education()
{
    $educations = Cache::remember('portfolio.educations', 3600, fn () => [
        [
            'category' => 'Higher Education',
            'institution' => 'Universitas Gadjah Mada',
            'program' => 'D4 Teknologi Rekayasa Perangkat Lunak',
            'period' => '2025 – Sekarang',
        ],
    ]);

    return view('education', compact('educations'));
}

}
