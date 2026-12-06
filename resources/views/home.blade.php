@extends('layouts.public')

@section('title', 'Home')

@section('content')
    <div class="space-y-24">

        {{-- Intro --}}
        <section class="max-w-3xl">
            <p class="eyebrow">Portfolio</p>

            <h1 class="mt-4 text-4xl font-semibold leading-[1.1] text-gray-900 sm:text-6xl">
                Devina Aulia<br class="hidden sm:block"> Tri Kurnia
            </h1>

            <p class="mt-6 max-w-xl text-lg leading-relaxed text-gray-600">
                Mahasiswa D4 Teknologi Rekayasa Perangkat Lunak.
            </p>

            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('projects') }}" class="btn-primary">Lihat Project</a>
                <a href="{{ route('contact') }}" class="btn-ghost">Hubungi Saya</a>
            </div>
        </section>

        {{-- Featured Projects --}}
        <section>
            <div class="section-head">
                <h2 class="text-xl font-semibold text-gray-900">Project Unggulan</h2>
                <a href="{{ route('projects') }}" class="link-accent text-sm">Semua project &rarr;</a>
            </div>

            @if ($featured->isNotEmpty())
                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($featured as $project)
                        <a href="{{ route('projects.public.show', $project->slug) }}" class="card">
                            @if ($project->thumbnail)
                                <img src="{{ asset('storage/' . $project->thumbnail) }}"
                                     alt="{{ $project->title }}"
                                     loading="lazy"
                                     class="h-44 w-full border-b border-gray-200 object-cover">
                            @else
                                <div class="flex h-44 items-center justify-center border-b border-gray-200 bg-gray-50 text-sm text-gray-400">
                                    Belum ada thumbnail
                                </div>
                            @endif

                            <div class="flex flex-1 flex-col p-5">
                                @if ($project->category)
                                    <p class="eyebrow">{{ $project->category->name }}</p>
                                @endif

                                <h3 class="mt-2 text-lg font-semibold text-gray-900">{{ $project->title }}</h3>

                                @if ($project->short_description)
                                    <p class="mt-2 text-sm leading-relaxed text-gray-600">{{ $project->short_description }}</p>
                                @endif

                                <span class="mt-auto pt-5 text-sm font-medium text-[#1e3a8a]">Lihat detail &rarr;</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500">Belum ada project unggulan.</p>
            @endif
        </section>

        {{-- Skills --}}
        <section>
            <div class="section-head">
                <h2 class="text-xl font-semibold text-gray-900">Skills</h2>
            </div>

            @if ($skills->isNotEmpty())
                <ul class="flex flex-wrap gap-2">
                    @foreach ($skills as $skill)
                        <li class="rounded border border-gray-200 px-3.5 py-1.5 text-sm text-gray-700">
                            {{ $skill->name }}
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-gray-500">Belum ada skill yang ditambahkan.</p>
            @endif
        </section>

    </div>
@endsection
