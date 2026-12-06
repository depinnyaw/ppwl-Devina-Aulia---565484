<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">

    <title>@yield('title', 'Admin') | Admin Portfolio</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gray-100" style="font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;">

@php
    // Daftar menu admin: [label, route, pola route aktif]
    $menu = [
        ['Dashboard',      'post.dashboard',      ['post.dashboard']],
        ['Projects',       'projects.index',      ['projects.index', 'projects.create', 'projects.edit', 'projects.show']],
        ['Trash Projects', 'projects.trash',      ['projects.trash']],
        ['Skills',         'skills.index',        ['skills.*']],
        ['Kategori',       'categories.index',    ['categories.*']],
        ['Pesan Masuk',    'post.contacts.index', ['post.contacts.*']],
        ['Profil Saya',    'profile.saya',        ['profile.saya']],
    ];
@endphp

    <div class="min-h-screen md:flex">

        {{-- Sidebar (di mobile tampil di atas konten) --}}
        <aside class="w-full shrink-0 text-white md:sticky md:top-0 md:h-screen md:w-64 md:self-start md:overflow-y-auto" style="background-color: #111827;">
            <div class="flex items-center justify-between px-6 py-5 md:block md:border-b md:border-gray-700 md:py-6">
                <div>
                    <h1 class="text-xl font-bold">Portfolio Admin</h1>
                    <p class="mt-1 hidden text-sm text-gray-400 md:block">Management Panel</p>
                </div>

                <a href="{{ route('home') }}" target="_blank" rel="noopener"
                   class="text-sm text-gray-300 hover:text-white md:mt-4 md:inline-block">
                    Lihat Website &rarr;
                </a>
            </div>

            <nav class="flex gap-2 overflow-x-auto px-4 pb-4 md:mt-6 md:block md:space-y-2 md:overflow-visible md:pb-0">
                @foreach ($menu as [$label, $routeName, $patterns])
                    <a href="{{ route($routeName) }}"
                       class="block whitespace-nowrap rounded-lg px-4 py-3 text-sm transition
                              {{ request()->routeIs($patterns) ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </nav>
        </aside>

        {{-- Konten --}}
        <div class="min-w-0 flex-1">

            <header style="z-index: 50;" class="sticky top-0 flex min-h-16 flex-wrap items-center justify-between gap-3 bg-white px-6 py-3 shadow-sm md:px-8">
                <h2 class="text-lg font-semibold text-gray-800">
                    @yield('title', 'Dashboard Admin')
                </h2>

                <div class="flex items-center gap-5">
                    <span class="text-sm text-gray-600">{{ Auth::user()->name }}</span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="text-sm font-medium text-red-600 hover:text-red-800">
                            Logout
                        </button>
                    </form>
                </div>
            </header>

            <main class="p-4 md:p-8">
                @yield('content')
            </main>
        </div>
    </div>

</body>
</html>
