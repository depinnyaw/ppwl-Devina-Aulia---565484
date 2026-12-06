@extends('layouts.public')

@section('title', 'About')

@section('content')
    <section class="grid gap-10 md:grid-cols-[15rem_1fr] md:gap-16">

        {{-- Foto. Untuk memasang foto asli, ganti blok "DA" di bawah dengan:
             <img src="{{ asset('images/foto.jpg') }}" alt="Devina Aulia Tri Kurnia"
                  class="aspect-square w-full rounded border border-gray-200 object-cover">
             lalu taruh fotonya di public/images/foto.jpg --}}
        <div>
            <div class="flex aspect-square w-40 items-center justify-center rounded border border-gray-200 bg-gray-50 text-5xl font-semibold tracking-tight text-[#1e3a8a] md:w-full">
                DA
            </div>
        </div>

        <div class="max-w-2xl">
            <h1 class="text-4xl font-semibold leading-tight text-gray-900 sm:text-5xl">
                Devina Aulia Tri Kurnia
            </h1>

            <p class="mt-3 text-gray-500">
                Software Engineering &middot; Universitas Gadjah Mada
            </p>

            <div class="mt-8 space-y-5 text-lg leading-relaxed text-gray-700">
                <p>
                    I'm a Software Engineering student at Universitas Gadjah Mada with an
                    interest in software development, data, and technology. I enjoy exploring
                    new technologies, building digital solutions, and continuously developing
                    my technical skills.
                </p>
                <p>
                    I'm always eager to learn, collaborate with others, and take on new
                    challenges as I grow as a developer.
                </p>
            </div>

            <div class="mt-10 border-t border-gray-200 pt-6">
                <p class="text-sm font-medium text-gray-900">Minat</p>
                <ul class="mt-3 flex flex-wrap gap-2">
                    @foreach (['Software Development', 'Data', 'Technology'] as $interest)
                        <li class="rounded border border-gray-200 px-3.5 py-1.5 text-sm text-gray-700">{{ $interest }}</li>
                    @endforeach
                </ul>
            </div>

            <div class="mt-10 flex flex-wrap gap-3">
                <a href="{{ route('projects') }}" class="btn-primary">Lihat Project</a>
                <a href="{{ route('contact') }}" class="btn-ghost">Hubungi Saya</a>
            </div>
        </div>

    </section>
@endsection
