<nav class="bg-white border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex justify-between items-center h-16">

            {{-- Logo / Nama --}}
            <a href="{{ route('home') }}"
               class="text-xl font-bold text-gray-800">
                My Portfolio
            </a>

            {{-- Menu Navigasi --}}
            <div class="flex items-center space-x-6">

                <a href="{{ route('home') }}"
                   class="text-gray-600 hover:text-blue-600">
                    Home
                </a>

                <a href="{{ route('about') }}"
                   class="text-gray-600 hover:text-blue-600">
                    About
                </a>

                <a href="{{ route('experience') }}"
                   class="text-gray-600 hover:text-blue-600">
                    Experience
                </a>

                <a href="{{ route('education') }}"
                   class="text-gray-600 hover:text-blue-600">
                    Education
                </a>

                <a href="{{ route('projects') }}"
                   class="text-gray-600 hover:text-blue-600">
                    Projects
                </a>

            </div>
        </div>
    </div>
</nav>
