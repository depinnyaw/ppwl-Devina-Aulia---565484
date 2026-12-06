@extends('post.layouts.app')

@section('title', 'Trash Projects')

@section('content')
    <div class="mx-auto max-w-5xl">

        @if (session('success'))
            <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-green-700">
                {{ session('success') }}
            </div>
        @endif

        <p class="mb-6 text-sm text-gray-500">
            Project di sini tidak tampil di website. Pulihkan untuk mengembalikannya,
            atau hapus permanen (beserta semua gambarnya).
        </p>

        <div class="space-y-4">
            @forelse ($projects as $project)
                <div class="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <div class="min-w-0">
                        <h3 class="font-semibold text-gray-800">{{ $project->title }}</h3>
                        <p class="mt-1 text-xs text-gray-500">
                            Dihapus pada {{ $project->deleted_at->format('d M Y, H:i') }}
                        </p>
                    </div>

                    <div class="flex gap-2">
                        <form action="{{ route('projects.restore', $project->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                                Restore
                            </button>
                        </form>

                        <form action="{{ route('projects.forceDelete', $project->id) }}" method="POST"
                              onsubmit="return confirm('Hapus permanen? Project dan semua gambarnya tidak bisa dikembalikan.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="rounded-lg border border-red-300 px-4 py-2 text-sm font-medium text-red-600 hover:bg-red-50">
                                Hapus Permanen
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="rounded-xl border border-dashed border-gray-300 bg-white p-10 text-center text-gray-500">
                    Trash kosong.
                </div>
            @endforelse
        </div>
    </div>
@endsection
