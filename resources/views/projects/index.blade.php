@extends('post.layouts.app')

@section('title', 'Pesan Masuk')

@section('content')
<div class="min-h-screen bg-gray-50 px-6 py-8">
    <div class="mx-auto max-w-7xl">

        {{-- Header --}}
        <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">
                    Pesan Masuk
                </h1>
                <p class="mt-1 text-sm text-gray-500">
                    Kelola pesan yang dikirim melalui formulir kontak portfolio.
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white px-5 py-3 shadow-sm">
                <p class="text-xs font-medium text-gray-500">Total Pesan</p>
                <p class="mt-1 text-2xl font-bold text-gray-800">
                    {{ $contacts->total() }}
                </p>
            </div>
        </div>

        {{-- Ringkasan --}}
        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Pesan Belum Dibaca</p>
                <p class="mt-2 text-2xl font-bold text-amber-600">
                    {{ \App\Models\Contact::where('is_read', false)->count() }}
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Pesan Sudah Dibaca</p>
                <p class="mt-2 text-2xl font-bold text-green-600">
                    {{ \App\Models\Contact::where('is_read', true)->count() }}
                </p>
            </div>
        </div>

        {{-- Tabel Pesan --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-100 px-6 py-5">
                <h2 class="text-lg font-semibold text-gray-800">
                    Daftar Pesan
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Pesan terbaru ditampilkan terlebih dahulu.
                </p>
            </div>

            @if ($contacts->isEmpty())
                <div class="px-6 py-16 text-center">
                    <p class="font-medium text-gray-700">
                        Belum ada pesan masuk
                    </p>
                    <p class="mt-1 text-sm text-gray-500">
                        Pesan dari formulir kontak akan muncul di sini.
                    </p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-gray-50 text-xs uppercase tracking-wide text-gray-500">
                            <tr>
                                <th class="px-6 py-4 font-semibold">Pengirim</th>
                                <th class="px-6 py-4 font-semibold">Subjek</th>
                                <th class="px-6 py-4 font-semibold">Waktu</th>
                                <th class="px-6 py-4 font-semibold">Status</th>
                                <th class="px-6 py-4 text-right font-semibold">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @foreach ($contacts as $contact)
                                <tr class="transition hover:bg-gray-50">

                                    <td class="px-6 py-4">
                                        <p class="font-semibold text-gray-800">
                                            {{ $contact->name }}
                                        </p>
                                        <p class="mt-1 text-xs text-gray-500">
                                            {{ $contact->email }}
                                        </p>
                                    </td>

                                    <td class="px-6 py-4 font-medium text-gray-700">
                                        {{ $contact->subject }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-gray-500">
                                        {{ $contact->created_at->format('d M Y') }}
                                        <p class="mt-1 text-xs text-gray-400">
                                            {{ $contact->created_at->format('H:i') }}
                                        </p>
                                    </td>

                                    <td class="px-6 py-4">
                                        @if ($contact->is_read)
                                            <span class="inline-flex rounded-full bg-green-50 px-3 py-1 text-xs font-medium text-green-700">
                                                Sudah dibaca
                                            </span>
                                        @else
                                            <span class="inline-flex rounded-full bg-amber-50 px-3 py-1 text-xs font-medium text-amber-700">
                                                Belum dibaca
                                            </span>
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-right">
                                        <a href="{{ route('post.contacts.show', $contact->id) }}"
                                           class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-xs font-medium text-white transition hover:bg-blue-700">
                                            Lihat Pesan
                                        </a>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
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
