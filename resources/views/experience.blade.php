@extends('layouts.public')

@section('title', 'Experience')

@section('content')
    <div class="max-w-3xl">
        <p class="eyebrow">Perjalanan</p>
        <h1 class="mt-4 text-4xl font-semibold text-gray-900 sm:text-5xl">Experience</h1>

        <p class="mt-5 leading-relaxed text-gray-600">
            Pengalaman organisasi, kepanitiaan, dan kegiatan yang
            menjadi bagian dari perjalanan dan pengembangan diri saya.
        </p>
    </div>

    <div class="mt-12 max-w-3xl divide-y divide-gray-200 border-t border-gray-200">
        @forelse ($experiences as $experience)
            <article class="py-8">
                <p class="eyebrow">{{ $experience['category'] }}</p>

                <h2 class="mt-2 text-xl font-semibold text-gray-900">{{ $experience['title'] }}</h2>

                <p class="mt-1 text-sm text-gray-500">{{ $experience['period'] }}</p>

                <p class="mt-4 leading-relaxed text-gray-600">{{ $experience['description'] }}</p>
            </article>
        @empty
            <p class="py-8 text-gray-500">Belum ada pengalaman.</p>
        @endforelse
    </div>
@endsection
