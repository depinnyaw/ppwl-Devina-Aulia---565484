@extends('layouts.public')

@section('title', 'Home')

@section('content')
    <div class="space-y-10">

        {{-- Welcome --}}
        <div class="rounded-xl bg-white p-8 shadow-sm">
            <h1 class="text-4xl font-bold text-gray-800">
                Welcome to My Portfolio
            </h1>

            <p class="mt-4 text-gray-600">
                Halo! Selamat datang di portfolio saya.
            </p>
        </div>

        {{-- Featured Projects --}}
        <section>
            <h2 class="mb-5 text-2xl font-bold text-gray-800">
                Featured Projects
            </h2>

            @if ($featured->isNotEmpty())
                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($featured as $project)
                        <div class="rounded-xl bg-white p-5 shadow-sm">
                            @if ($project->thumbnail)
                                <img
                                    src="{{ asset('storage/' . $project->thumbnail) }}"
                                    alt="{{ $project->title }}"
                                    class="mb-4 h-48 w-full rounded-lg object-cover"
                                >
                            @endif

                            <h3 class="text-lg font-semibold text-gray-800">
                                {{ $project->title }}
                            </h3>

                            <p class="mt-2 text-sm text-gray-600">
                                {{ $project->short_description }}
                            </p>

                            @if ($project->category)
                                <span class="mt-3 inline-block text-sm text-blue-600">
                                    {{ $project->category->name }}
                                </span>
                            @endif

                            <a
                                href="{{ route('projects') }}"
                                class="mt-4 block text-sm font-semibold text-blue-600 hover:underline"
                            >
                                Lihat Project
                            </a>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500">
                    Belum ada project unggulan.
                </p>
            @endif
        </section>

        {{-- Skills --}}
        <section>
            <h2 class="mb-5 text-2xl font-bold text-gray-800">
                My Skills
            </h2>

            @if ($skills->isNotEmpty())
                <div class="flex flex-wrap gap-3">
                    @foreach ($skills as $skill)
                        <span class="rounded-lg bg-white px-4 py-2 text-sm text-gray-700 shadow-sm">
                            {{ $skill->name }}
                        </span>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500">
                    Belum ada skill yang ditambahkan.
                </p>
            @endif
        </section>

    </div>
@endsection
