@php
    $links = [
        ['Home',       'home',       ['home']],
        ['About',      'about',      ['about']],
        ['Experience', 'experience', ['experience']],
        ['Education',  'education',  ['education']],
        ['Projects',   'projects',   ['projects', 'projects.public.show']],
        ['Post',       'projects.index', ['projects.index']],
        ['Contact',    'contact',    ['contact']],

    ];
@endphp

<nav x-data="{ open: false }" class="sticky top-0 border-b border-gray-200 bg-white" style="z-index: 50;">
    <div class="mx-auto flex h-16 max-w-5xl items-center justify-between px-4 sm:px-6">

        <a href="{{ route('home') }}" class="text-base font-semibold tracking-tight text-gray-900">
            Devina Aulia
        </a>

        {{-- Menu desktop --}}
        <div class="hidden items-center gap-7 text-sm md:flex">
            @foreach ($links as [$label, $routeName, $patterns])
                <a href="{{ route($routeName) }}"
                   @if (request()->routeIs($patterns)) aria-current="page" @endif
                   class="border-b-2 py-[1.15rem] transition-colors
                          {{ request()->routeIs($patterns)
                              ? 'border-[#1e3a8a] font-medium text-gray-900'
                              : 'border-transparent text-gray-500 hover:text-gray-900' }}">
                    {{ $label }}
                </a>
            @endforeach

                        @guest
                <a href="{{ route('login') }}"
                   class="rounded border border-[#1e3a8a] px-3 py-1.5 text-[#1e3a8a] transition-colors hover:bg-[#1e3a8a] hover:text-white">
                    Login
                </a>
            @endguest
            {{-- Tombol Dashboard: hanya terlihat oleh admin yang sedang login --}}
            @auth
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('post.dashboard') }}"
                       class="rounded border border-[#1e3a8a] px-3 py-1.5 text-[#1e3a8a] transition-colors hover:bg-[#1e3a8a] hover:text-white">
                        Dashboard
                    </a>
                @endif
            @endauth
        </div>

        {{-- Tombol menu mobile --}}
        <button type="button"
                @click="open = ! open"
                :aria-expanded="open.toString()"
                aria-label="Buka menu"
                class="inline-flex items-center justify-center rounded p-2 text-gray-600 hover:text-gray-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1e3a8a] md:hidden">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path x-show="! open" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 7h16M4 12h16M4 17h16" />
                <path x-show="open" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    {{-- Menu mobile --}}
    <div x-show="open" x-cloak class="border-t border-gray-200 bg-white md:hidden">
        <div class="px-4 py-2">
            @foreach ($links as [$label, $routeName, $patterns])
                <a href="{{ route($routeName) }}"
                   class="block border-l-2 px-3 py-2.5 text-sm
                          {{ request()->routeIs($patterns)
                              ? 'border-[#1e3a8a] font-medium text-gray-900'
                              : 'border-transparent text-gray-500 hover:text-gray-900' }}">
                    {{ $label }}
                </a>
            @endforeach

            @guest
                <a href="{{ route('login') }}"
                   class="block border-l-2 border-transparent px-3 py-2.5 text-sm font-medium text-[#1e3a8a]">
                    Login
                </a>
            @endguest

            @auth
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('post.dashboard') }}"
                       class="block border-l-2 border-transparent px-3 py-2.5 text-sm font-medium text-[#1e3a8a]">
                        Dashboard
                    </a>
                @endif
            @endauth
        </div>
    </div>
</nav>
