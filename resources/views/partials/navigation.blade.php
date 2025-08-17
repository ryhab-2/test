<nav class="bg-white shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <a href="{{ route('home') }}" class="text-xl font-bold text-blue-600">
                    Civic Spark
                </a>
            </div>
            
            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('home') }}" class="text-gray-700 hover:text-blue-600">Home</a>
                <a href="{{ route('projects.index') }}" class="text-gray-700 hover:text-blue-600">Projects</a>
                <a href="{{ route('news.index') }}" class="text-gray-700 hover:text-blue-600">News</a>
                <a href="{{ route('events.index') }}" class="text-gray-700 hover:text-blue-600">Events</a>
                <a href="{{ route('contact') }}" class="text-gray-700 hover:text-blue-600">Contact</a>
            </div>
            
            <div class="md:hidden flex items-center">
                <button class="text-gray-700 hover:text-blue-600">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
</nav>
