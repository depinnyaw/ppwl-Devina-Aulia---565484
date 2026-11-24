@extends('layouts.app')

@section('title', 'Contact')

@section('content')
<div class="max-w-3xl mx-auto py-10 px-4">
    <h1 class="text-2xl font-bold mb-6">Contact Us</h1>

    @if (session('success'))
        <div class="bg-green-100 text-green-700 p-4 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('contact.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label for="name">Nama</label>
            <input type="text" name="name" id="name"
                value="{{ old('name') }}"
                class="w-full border rounded p-2">
            @error('name')
                <p class="text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="email">Email</label>
            <input type="email" name="email" id="email"
                value="{{ old('email') }}"
                class="w-full border rounded p-2">
            @error('email')
                <p class="text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="subject">Subjek</label>
            <input type="text" name="subject" id="subject"
                value="{{ old('subject') }}"
                class="w-full border rounded p-2">
            @error('subject')
                <p class="text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="message">Pesan</label>
            <textarea name="message" id="message"
                class="w-full border rounded p-2"
                rows="5">{{ old('message') }}</textarea>
            @error('message')
                <p class="text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit"
            class="bg-blue-600 text-white px-4 py-2 rounded">
            Kirim Pesan
        </button>
    </form>
</div>
@endsection