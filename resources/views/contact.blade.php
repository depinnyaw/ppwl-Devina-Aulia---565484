@extends('layouts.public')

@section('title', 'Contact')

@section('content')
@php
    $channels = [
        ['Email',     'devinaaulia.t.k@gmail.com',  'mailto:devinaaulia.t.k@gmail.com'],
        ['LinkedIn',  'in/devinaauliatk',           'https://www.linkedin.com/in/devinaauliatk/'],
        ['Instagram', '@dvinnedd',                  'https://www.instagram.com/dvinnedd/'],
    ];
    $label = 'mb-1 block text-sm font-medium text-gray-900';
@endphp

<div class="grid gap-12 md:grid-cols-5 md:gap-16">

    {{-- Info kontak --}}
    <div class="md:col-span-2">
        <h1 class="text-3xl font-semibold text-gray-900 sm:text-4xl">Hubungi Saya</h1>

        <p class="mt-4 leading-relaxed text-gray-600">
            Ada pertanyaan atau ingin berkolaborasi? Kirim pesan lewat formulir,
            atau hubungi saya langsung.
        </p>

        <dl class="mt-8 divide-y divide-gray-200 border-y border-gray-200 text-sm">
            @foreach ($channels as [$name, $text, $url])
                <div class="flex items-center justify-between gap-4 py-3">
                    <dt class="text-gray-500">{{ $name }}</dt>
                    <dd>
                        <a href="{{ $url }}"
                           @if (! str_starts_with($url, 'mailto:')) target="_blank" rel="noopener noreferrer" @endif
                           class="link-accent break-all">{{ $text }}</a>
                    </dd>
                </div>
            @endforeach
        </dl>
    </div>

    {{-- Formulir --}}
    <div class="md:col-span-3">
        @if (session('success'))
            <div class="mb-6 rounded border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800" role="status">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('contact.store') }}" method="POST" class="space-y-4">
            @csrf

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="name" class="{{ $label }}">Nama</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required maxlength="100" class="field">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="{{ $label }}">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required maxlength="100" class="field">
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="subject" class="{{ $label }}">Subjek <span class="font-normal text-gray-400">(opsional)</span></label>
                <input type="text" name="subject" id="subject" value="{{ old('subject') }}" maxlength="200" class="field">
                @error('subject')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="message" class="{{ $label }}">Pesan</label>
                <textarea name="message" id="message" rows="5" required minlength="10" maxlength="5000" class="field">{{ old('message') }}</textarea>
                @error('message')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="btn-primary">Kirim Pesan</button>
        </form>
    </div>

</div>
@endsection
