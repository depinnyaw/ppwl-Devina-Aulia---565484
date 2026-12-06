@extends('layouts.public')

@section('title', 'Projects')

@section('content')

    {{-- Header --}}
    <p class="eyebrow">Karya</p>
    <h1 class="mt-4 mb-10 text-4xl font-semibold text-gray-900 sm:text-5xl">
        Projects
    </h1>

    {{-- Search, Filter, dan Sorting --}}
    <form method="GET"
          action="{{ route('projects') }}"
          class="mb-6 flex flex-wrap gap-3">

        {{-- Search --}}
        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari project..."
            class="field w-auto"
        >

        {{-- Filter Kategori --}}
        <select name="category"
                class="field w-auto">

            <option value="">Semua kategori</option>

            @foreach ($categories as $category)
                <option
                    value="{{ $category->slug }}"
                    @selected(request('category') === $category->slug)
                >
                    {{ $category->name }}
                </option>
            @endforeach

        </select>

        {{-- Filter Technology --}}
        <select name="technology"
                class="field w-auto">

            <option value="">Semua teknologi</option>

            @foreach ($technologies as $technology)
                <option
                    value="{{ $technology->slug }}"
                    @selected(request('technology') === $technology->slug)
                >
                    {{ $technology->name }}
                </option>
            @endforeach

        </select>

        {{-- Sorting --}}
        <select name="sort"
                class="field w-auto">

            <option value=""
                @selected(!request('sort'))>
                Terbaru
            </option>

            <option value="terlama"
                @selected(request('sort') === 'terlama')>
                Terlama
            </option>

            <option value="az"
                @selected(request('sort') === 'az')>
                Judul A-Z
            </option>

            <option value="tanggal_terbaru"
                @selected(request('sort') === 'tanggal_terbaru')>
                Tanggal Project Terbaru
            </option>

            <option value="tanggal_terlama"
                @selected(request('sort') === 'tanggal_terlama')>
                Tanggal Project Terlama
            </option>

        </select>

        {{-- Tombol Cari --}}
        <button type="submit"
                class="btn-primary">
            Cari
        </button>

        {{-- Reset --}}
        <a href="{{ route('projects') }}"
           class="btn-ghost">
            Reset
        </a>

    </form>

    {{-- Jumlah Hasil --}}
    <p class="mb-6 text-sm text-gray-500">
        {{ $totalResults }} hasil ditemukan.
    </p>

    {{-- Daftar Project --}}
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">

        @forelse ($projects as $project)

            <a href="{{ route('projects.public.show', $project->slug) }}" class="card">

                {{-- Thumbnail --}}
                @if ($project->thumbnail)
                    <img
                        src="{{ asset('storage/' . $project->thumbnail) }}"
                        alt="{{ $project->title }}"
                        loading="lazy"
                        class="h-44 w-full border-b border-gray-200 object-cover"
                    >
                @else
                    <div class="flex h-44 items-center justify-center border-b border-gray-200 bg-gray-50 text-sm text-gray-400">
                        Belum ada thumbnail
                    </div>
                @endif

                {{-- Informasi Project --}}
                <div class="flex flex-1 flex-col p-5">

                    <div class="flex items-baseline justify-between gap-3">
                        @if ($project->category)
                            <p class="eyebrow">{{ $project->category->name }}</p>
                        @else
                            <span></span>
                        @endif

                        @if ($project->project_date)
                            <p class="text-xs text-gray-500">{{ $project->project_date->format('M Y') }}</p>
                        @endif
                    </div>

                    <h2 class="mt-2 text-lg font-semibold text-gray-900">
                        {{ $project->title }}
                    </h2>

                    <p class="mt-2 text-sm leading-relaxed text-gray-600">
                        {{ $project->short_description ?: \Illuminate\Support\Str::limit($project->description, 120) }}
                    </p>

                    @if ($project->technologies->isNotEmpty())
                        <div class="mt-4 flex flex-wrap gap-1.5">
                            @foreach ($project->technologies as $technology)
                                <span class="tag">{{ $technology->name }}</span>
                            @endforeach
                        </div>
                    @endif

                    <span class="mt-auto pt-5 text-sm font-medium text-[#1e3a8a]">Lihat detail &rarr;</span>

                </div>

            </a>

        @empty

            <p class="text-gray-500 col-span-full text-center py-10">
                Tidak ada project yang cocok.
            </p>

        @endforelse

    </div>

    {{-- Pagination --}}
    <div class="mt-8">
        {{ $projects->links() }}
    </div>

@endsection