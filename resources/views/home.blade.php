@extends('layouts.app')

@section('title', 'Home - Civic Spark')

@section('content')
<div class="min-h-screen">
    <!-- Hero Section -->
    <section class="hero-section pt-16 pb-20 bg-gradient-to-r from-blue-600 to-purple-600">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-12 items-center min-h-[600px]">
                <!-- Left Column - Content -->
                <div class="text-white space-y-8 animate-slide-up">
                    <div class="space-y-4">
                        <h1 class="text-5xl lg:text-6xl font-bold leading-tight">
                            Building Stronger
                            <span class="block gradient-text">Communities</span>
                            Together
                        </h1>
                        <p class="text-xl text-white/90 leading-relaxed max-w-2xl">
                            Join thousands of volunteers making a real difference in our communities. 
                            From local initiatives to city-wide projects, every contribution matters.
                        </p>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('contact') }}" class="bg-white text-blue-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
                            Get Involved Today
                        </a>
                        <a href="{{ route('projects.index') }}" class="border border-white text-white px-6 py-3 rounded-lg font-semibold hover:bg-white hover:text-blue-600 transition">
                            Learn More
                        </a>
                    </div>

                    <!-- Stats -->
                    <div class="grid grid-cols-3 gap-8 pt-8">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-white">2.5K+</div>
                            <div class="text-sm text-white/80">Active Volunteers</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-white">150+</div>
                            <div class="text-sm text-white/80">Projects Completed</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-white">25</div>
                            <div class="text-sm text-white/80">Communities Served</div>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Visual -->
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1559027615-cd4628902d4a?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                         alt="Community volunteers working together" 
                         class="rounded-2xl shadow-2xl w-full h-[500px] object-cover">
                </div>
            </div>
        </div>
    </section>

    <!-- Projects Section -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-center mb-12">Featured Projects</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($projects as $project)
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                        <img src="{{ $project->image ?? 'https://via.placeholder.com/400x250' }}" 
                             alt="{{ $project->title }}" 
                             class="w-full h-48 object-cover">
                        <div class="p-6">
                            <h3 class="text-xl font-semibold mb-2">{{ $project->title }}</h3>
                            <p class="text-gray-600 mb-4">{{ Str::limit($project->description, 100) }}</p>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-500">{{ $project->location }}</span>
                                <a href="{{ route('projects.show', $project->slug) }}" 
                                   class="text-blue-600 hover:text-blue-800 font-medium">
                                    Learn More →
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- News Section -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-center mb-12">Latest News</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($news as $newsItem)
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                        <img src="{{ $newsItem->image ?? 'https://via.placeholder.com/400x250' }}" 
                             alt="{{ $newsItem->title }}" 
                             class="w-full h-48 object-cover">
                        <div class="p-6">
                            <h3 class="text-xl font-semibold mb-2">{{ $newsItem->title }}</h3>
                            <p class="text-gray-600 mb-4">{{ Str::limit($newsItem->excerpt ?? $newsItem->content, 100) }}</p>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-500">{{ $newsItem->published_at->format('M d, Y') }}</span>
                                <a href="{{ route('news.show', $newsItem->slug) }}" 
                                   class="text-blue-600 hover:text-blue-800 font-medium">
                                    Read More →
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Events Section -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-center mb-12">Upcoming Events</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($events as $event)
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                        <img src="{{ $event->image ?? 'https://via.placeholder.com/400x250' }}" 
                             alt="{{ $event->title }}" 
                             class="w-full h-48 object-cover">
                        <div class="p-6">
                            <h3 class="text-xl font-semibold mb-2">{{ $event->title }}</h3>
                            <p class="text-gray-600 mb-4">{{ Str::limit($event->description, 100) }}</p>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-500">{{ $event->start_date->format('M d, Y') }}</span>
                                <a href="{{ route('events.show', $event->id) }}" 
                                   class="text-blue-600 hover:text-blue-800 font-medium">
                                    View Event →
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</div>
@endsection
