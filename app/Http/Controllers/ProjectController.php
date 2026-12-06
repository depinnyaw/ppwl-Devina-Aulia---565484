<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use App\Models\Project;
use App\Models\Category;
use App\Models\Technology;

class ProjectController extends Controller
{
    // Menampilkan daftar project
    
public function index()
{
    // Mengambil parameter dari URL
    $search = request('search');
    $status = request()->query('status');
    $perPage = request()->query('per_page', 5);

    // Membatasi pilihan jumlah data per halaman
    if (!in_array((int) $perPage, [5, 10, 25])) {
        $perPage = 5;
    }

    // Memastikan status hanya draft atau published
    if (!in_array($status, ['draft', 'published'], true)) {
        $status = null;
    }

    // Query project
    $projects = Project::query()
        ->with(['category', 'technologies'])

        // Search berdasarkan judul
        ->when($search, function ($query, $search) {
            $query->where('title', 'like', "%{$search}%");
        })

        // Filter berdasarkan status
        ->when($status, function ($query, $status) {
            $query->where('status', $status);
        })

        // Pagination
        ->paginate((int) $perPage)
        ->withQueryString();

    return view('projects.index', compact(
        'projects',
        'search',
        'status',
        'perPage'
    ));
}


    // Menampilkan form tambah project
    public function create()
    {
        $categories = Category::all();
        $technologies = Technology::all();

        return view('projects.create', compact(
            'categories',
            'technologies'
        ));
    }

    // Menyimpan project baru
    public function store(Request $request)
    {
        $validatedData = $request->validate([
        'title' => 'required|string|min:5|max:255',
        'description' => 'required|string|min:10',

        'short_description' => 'nullable|string|max:255',
        'project_date' => 'nullable|date',
        'status' => 'required|in:draft,published',
        'is_featured' => 'sometimes|boolean',
        'project_url' => 'nullable|url|max:255',
        'repository_url' => 'nullable|url|max:255',

        'category_id' => 'nullable|exists:categories,id',
        'technologies' => 'nullable|array',
        'technologies.*' => 'exists:technologies,id',
        'thumbnail' => [
            'nullable',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:2048',
            'dimensions:min_width=400,min_height=300',
        ],
]);

        // Membuat slug otomatis
        $baseSlug = Str::slug($validatedData['title']);
        $slug = $baseSlug;
        $counter = 1;

        while (Project::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        $validatedData['slug'] = $slug;
        $validatedData['is_featured'] = $request->boolean('is_featured');

        // Upload thumbnail
        if ($request->hasFile('thumbnail')) {
            $validatedData['thumbnail'] = $request->file('thumbnail')
                ->store('projects/thumbnails', 'public');
        }

        // Memisahkan data teknologi
        $technologyIds = $validatedData['technologies'] ?? [];
        unset($validatedData['technologies']);

        // Menyimpan project
        $project = Project::create($validatedData);

        // Menghubungkan project dengan teknologi
        $project->technologies()->attach($technologyIds);

        // Menghapus cache featured projects
        Cache::forget('portfolio.featured');

        return redirect()->route('projects.index')
            ->with('success', 'Project berhasil ditambahkan.');
    }

    // Menampilkan detail project admin
    public function show(Project $project)
    {
        $project->load(['category', 'technologies', 'images']);

        return view('projects.show', compact('project'));
    }

    // Menampilkan detail project publik berdasarkan slug
    public function publicShow(string $slug)
    {
        $project = Project::published()
            ->with(['images', 'category', 'technologies'])
            ->where('slug', $slug)
            ->firstOrFail();

        return view('projects.public-show', compact('project'));
    }

    // Menampilkan form edit project
    public function edit(Project $project)
    {
        $categories = Category::all();
        $technologies = Technology::all();

        $project->load('technologies');

        return view('projects.edit', compact(
            'project',
            'categories',
            'technologies'
        ));
    }

    // Memperbarui project
    public function update(Request $request, string $id)
    {
        $validatedData = $request->validate([
        'title' => 'required|string|min:5|max:255',
        'description' => 'required|string|min:10',

        'short_description' => 'nullable|string|max:255',
        'project_date' => 'nullable|date',
        'status' => 'required|in:draft,published',
        'is_featured' => 'sometimes|boolean',
        'project_url' => 'nullable|url|max:255',
        'repository_url' => 'nullable|url|max:255',

        'category_id' => 'nullable|exists:categories,id',
        'technologies' => 'nullable|array',
        'technologies.*' => 'exists:technologies,id',
        'thumbnail' => [
            'nullable',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:2048',
            'dimensions:min_width=400,min_height=300',
        ],
    ]);

        $project = Project::findOrFail($id);

        // Checkbox yang tidak dicentang tidak dikirim browser, jadi harus diubah ke false
        $validatedData['is_featured'] = $request->boolean('is_featured');

        // Membuat slug baru jika judul berubah
        if ($project->title !== $validatedData['title']) {
            $baseSlug = Str::slug($validatedData['title']);
            $slug = $baseSlug;
            $counter = 1;

            while (
                Project::where('slug', $slug)
                    ->where('id', '!=', $project->id)
                    ->exists()
            ) {
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            }

            $validatedData['slug'] = $slug;
        }

        // Mengganti thumbnail jika ada file baru
        if ($request->hasFile('thumbnail')) {
            if ($project->thumbnail) {
                Storage::disk('public')->delete($project->thumbnail);
            }

            $validatedData['thumbnail'] = $request->file('thumbnail')
                ->store('projects/thumbnails', 'public');
        }

        // Memisahkan data teknologi
        $technologyIds = $validatedData['technologies'] ?? [];
        unset($validatedData['technologies']);

        // Memperbarui project
        $project->update($validatedData);

        // Memperbarui relasi teknologi
        $project->technologies()->sync($technologyIds);

        // Menghapus cache featured projects
        Cache::forget('portfolio.featured');

        return redirect()->route('projects.index')
            ->with('success', 'Project berhasil diperbarui.');
    }

    // Menghapus project (soft delete)
    public function destroy(string $id)
    {
        $project = Project::findOrFail($id);

        // Soft delete: file gambar sengaja TIDAK dihapus supaya project
        // masih utuh saat dipulihkan dari Trash. File baru dihapus di forceDelete().
        $project->delete();

        // Menghapus cache featured projects
        Cache::forget('portfolio.featured');

        return redirect()->route('projects.index')
            ->with('success', 'Project dipindahkan ke Trash.');
    }

    // Menampilkan project yang dihapus
    public function trash()
    {
        $projects = Project::onlyTrashed()->get();

        return view('projects.trash', compact('projects'));
    }

    // Memulihkan project
    public function restore($id)
    {
        $project = Project::onlyTrashed()->findOrFail($id);

        $project->restore();

        Cache::forget('portfolio.featured');

        return redirect()->route('projects.trash')
            ->with('success', 'Project berhasil dipulihkan.');
    }

    // Menghapus project secara permanen
    public function forceDelete($id)
    {
        $project = Project::onlyTrashed()->findOrFail($id);

        if ($project->thumbnail) {
            Storage::disk('public')->delete($project->thumbnail);
        }

        // Hapus juga file gallery (baris tabelnya ikut terhapus saat forceDelete)
        foreach ($project->images as $image) {
            Storage::disk('public')->delete($image->image);
        }

        $project->images()->delete();

        $project->forceDelete();

        Cache::forget('portfolio.featured');

        return redirect()->route('projects.trash')
            ->with('success', 'Project berhasil dihapus secara permanen.');
    }
}
