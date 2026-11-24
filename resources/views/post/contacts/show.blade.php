@extends('post.layouts.app')

@section('title', 'Detail Pesan')

@section('content')
<div class="min-h-screen bg-gray-50 px-6 py-8">
    <div class="mx-auto max-w-4xl">

        {{-- Header --}}
        <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">
                    Detail Pesan
                </h1>
                <p class="mt-1 text-sm text-gray-500">
                    Informasi lengkap pesan yang dikirim melalui formulir kontak.
                </p>
            </div>
        </div>

        {{-- Informasi Pengirim --}}
        <div class="mb-6 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <div class="mb-5 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-800">
                    Informasi Pengirim
                </h2>

                @if ($contact->is_read)
                    <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-medium text-green-700">
                        Sudah dibaca
                    </span>
                @else
                    <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-medium text-amber-700">
                        Belum dibaca
                    </span>
                @endif
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        Nama
                    </p>
                    <p class="mt-2 text-sm font-semibold text-gray-800">
                        {{ $contact->name }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        Email
                    </p>
                    <p class="mt-2 break-all text-sm font-semibold text-gray-800">
                        {{ $contact->email }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        Subjek
                    </p>
                    <p class="mt-2 text-sm font-semibold text-gray-800">
                        {{ $contact->subject }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                        Waktu Pengiriman
                    </p>
                    <p class="mt-2 text-sm font-semibold text-gray-800">
                        {{ $contact->created_at->format('d M Y, H:i') }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Isi Pesan --}}
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <div class="mb-5 border-b border-gray-100 pb-4">
                <h2 class="text-lg font-semibold text-gray-800">
                    Isi Pesan
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Pesan yang dikirim oleh {{ $contact->name }}.
                </p>
            </div>

            <div class="rounded-lg bg-gray-50 p-5">
                <p class="whitespace-pre-line break-words text-sm leading-7 text-gray-700">{{ $contact->message }}</p>
            </div>
        </div>

        {{-- Tombol Kembali --}}
        <div class="mt-6">
            <a href="{{ route('post.contacts.index') }}"
               class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-100">
                ← Kembali ke Pesan Masuk
            </a>
        </div>

    </div>
</div>
@endsection
