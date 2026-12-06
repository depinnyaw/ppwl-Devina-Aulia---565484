@extends('layouts.public')

@section('title', 'Education')

@section('content')
    <div class="max-w-3xl">
        <p class="eyebrow">Akademik</p>
        <h1 class="mt-4 text-4xl font-semibold text-gray-900 sm:text-5xl">Education</h1>

        <p class="mt-5 leading-relaxed text-gray-600">
            Riwayat pendidikan dan perjalanan akademik saya.
        </p>
    </div>

    <div class="mt-12 max-w-3xl divide-y divide-gray-200 border-t border-gray-200">
        @forelse ($educations as $education)
            <article class="py-8">
                <p class="eyebrow">{{ $education['category'] }}</p>

                <h2 class="mt-2 text-xl font-semibold text-gray-900">{{ $education['institution'] }}</h2>

                <p class="mt-2 text-gray-600">{{ $education['program'] }}</p>

                <p class="mt-1 text-sm text-gray-500">{{ $education['period'] }}</p>
            </article>
        @empty
            <p class="py-8 text-gray-500">Belum ada riwayat pendidikan.</p>
        @endforelse
    </div>
@endsection
