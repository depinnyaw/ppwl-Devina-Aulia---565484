@extends('layouts.public')

@section('title', $project->title)

@section('content')
<article>

    <a href="{{ route('projects') }}" class="text-sm text-gray-500 hover:text-gray-900">
        &larr; Semua Project
    </a>

    {{-- Judul & info singkat --}}
    <header class="mt-6">
        <h1 class="text-4xl font-semibold text-gray-900 sm:text-5xl">{{ $project->title }}</h1>

        <div class="mt-3 flex flex-wrap items-center gap-3 text-sm text-gray-500">
            @if ($project->category)
                <span class="eyebrow">
                    {{ $project->category->name }}
                </span>
            @endif

            @if ($project->project_date)
                <time datetime="{{ $project->project_date->toDateString() }}">
                    {{ $project->project_date->format('d M Y') }}
                </time>
            @endif
        </div>

        @if ($project->short_description)
            <p class="mt-5 max-w-2xl text-lg leading-relaxed text-gray-600">{{ $project->short_description }}</p>
        @endif

        {{-- Link demo & repository (hanya tampil jika diisi) --}}
        @if ($project->project_url || $project->repository_url)
            <div class="mt-5 flex flex-wrap gap-3">
                @if ($project->project_url)
                    <a href="{{ $project->project_url }}" target="_blank" rel="noopener noreferrer"
                       class="btn-primary">
                        Lihat Demo
                    </a>
                @endif

                @if ($project->repository_url)
                    <a href="{{ $project->repository_url }}" target="_blank" rel="noopener noreferrer"
                       class="btn-ghost">
                        Repository
                    </a>
                @endif
            </div>
        @endif
    </header>

    {{-- Thumbnail --}}
    @if ($project->thumbnail)
        <img src="{{ asset('storage/' . $project->thumbnail) }}"
             alt="{{ $project->title }}"
             class="mt-10 max-h-[480px] w-full rounded border border-gray-200 object-cover">
    @endif

    {{-- Deskripsi --}}
    <section class="mt-12 max-w-3xl">
        <h2 class="section-head text-lg font-semibold text-gray-900">Deskripsi</h2>
        <p class="whitespace-pre-line leading-relaxed text-gray-600">{{ $project->description }}</p>
    </section>

    {{-- Teknologi --}}
    <section class="mt-12">
        <h2 class="section-head text-lg font-semibold text-gray-900">Teknologi yang Digunakan</h2>

        <div class="flex flex-wrap gap-2">
            @forelse ($project->technologies as $technology)
                <span class="rounded border border-gray-200 px-3.5 py-1.5 text-sm text-gray-700">
                    {{ $technology->name }}
                </span>
            @empty
                <p class="text-sm text-gray-500">Tidak ada teknologi.</p>
            @endforelse
        </div>
    </section>

    {{-- Gallery --}}
    <section class="mt-12">
        <h2 class="section-head text-lg font-semibold text-gray-900">Galeri</h2>

        @if ($project->images->count() > 0)
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($project->images as $image)
                    <figure class="overflow-hidden rounded border border-gray-200 bg-white">
                        <img src="{{ asset('storage/' . $image->image) }}"
                             alt="{{ $image->caption ?? $project->title }}"
                             loading="lazy"
                             class="h-56 w-full object-cover">

                        @if ($image->caption)
                            <figcaption class="p-4 text-sm text-gray-600">{{ $image->caption }}</figcaption>
                        @endif
                    </figure>
                @endforeach
            </div>
        @else
            <p class="text-gray-500">Belum ada gambar gallery untuk project ini.</p>
        @endif
    </section>

</article>
@endsection
