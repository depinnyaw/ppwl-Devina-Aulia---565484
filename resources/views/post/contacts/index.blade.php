@extends('post.layouts.app')

@section('title', 'Pesan Masuk')

@section('content')
<div class="min-h-screen bg-gray-50 px-6 py-8">
    <div class="mx-auto max-w-7xl">

        {{-- Header --}}
        <div class="mb-8">
            <p class="text-sm font-medium text-blue-600">COMMUNICATION</p>
            <h1 class="mt-1 text-3xl font-bold text-gray-800">
                Pesan Masuk
            </h1>
            <p class="mt-2 text-sm text-gray-500">
                Lihat dan kelola pesan yang dikirim melalui formulir kontak.
            </p>
        </div>

        {{-- Ringkasan --}}
        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-gray-500">Total Pesan</p>
                <p class="mt-2 text-2xl font-bold text-gray-800">
                    {{ \App\Models\Contact::count() }}
                </p>
                <p class="mt-1 text-xs text-gray-400">Seluruh pesan masuk</p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-gray-500">Belum Dibaca</p>
                <p class="mt-2 text-2xl font-bold text-amber-600">
                    {{ \App\Models\Contact::where('is_read', false)->count() }}
                </p>
                <p class="mt-1 text-xs text-gray-400">Pesan yang perlu diperiksa</p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-gray-500">Sudah Dibaca</p>
                <p class="mt-2 text-2xl font-bold text-green-600">
                    {{ \App\Models\Contact::where('is_read', true)->count() }}
                </p>
                <p class="mt-1 text-xs text-gray-400">Pesan yang telah diperiksa</p>
            </div>

        </div>

        {{-- Daftar Pesan --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 px-6 py-5">
                <div>
                    <h2 class="text-lg font-semibold text-gray-800">
                        Semua Pesan
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        {{ $contacts->total() }} pesan ditemukan
                    </p>
                </div>
            </div>

            @if ($contacts->isEmpty())

                <div class="px-6 py-16 text-center">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-gray-100 text-xl text-gray-400">
                        ✉
                    </div>
                    <h3 class="mt-4 font-semibold text-gray-800">
                        Belum ada pesan
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Pesan yang dikirim melalui formulir kontak akan muncul di sini.
                    </p>
                </div>

            @else

                <div class="divide-y divide-gray-100">

                    @foreach ($contacts as $contact)

                        <div class="flex flex-col gap-4 px-6 py-5 transition hover:bg-gray-50 sm:flex-row sm:items-center sm:justify-between">

                            {{-- Informasi Pesan --}}
                            <div class="min-w-0 flex-1">

                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="font-semibold text-gray-800">
                                        {{ $contact->name }}
                                    </h3>

                                    @if ($contact->is_read)
                                        <span class="rounded-full bg-green-50 px-2.5 py-1 text-xs font-medium text-green-700">
                                            Sudah dibaca
                                        </span>
                                    @else
                                        <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-700">
                                            Belum dibaca
                                        </span>
                                    @endif
                                </div>

                                <p class="mt-1 text-xs text-gray-500">
                                    {{ $contact->email }}
                                </p>

                                <p class="mt-3 text-sm font-medium text-gray-700">
                                    {{ $contact->subject }}
                                </p>

                                <p class="mt-1 max-w-3xl truncate text-sm text-gray-500">
                                    {{ $contact->message }}
                                </p>

                                <p class="mt-2 text-xs text-gray-400">
                                    {{ $contact->created_at->format('d M Y, H:i') }}
                                </p>

                            </div>

                            {{-- Aksi --}}
                            <div class="flex shrink-0 items-center">
                                <a href="{{ route('post.contacts.show', $contact->id) }}"
                                   class="inline-flex items-center gap-2 rounded-lg border border-blue-200 bg-blue-50 px-4 py-2 text-sm font-medium text-blue-700 transition hover:border-blue-300 hover:bg-blue-100">
                                    Lihat Detail
                                    <span>→</span>
                                </a>
                            </div>

                        </div>

                    @endforeach

                </div>

                {{-- Pagination --}}
                <div class="border-t border-gray-100 px-6 py-4">
                    {{ $contacts->links() }}
                </div>

            @endif

        </div>

    </div>
</div>
@endsection
