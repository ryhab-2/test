@extends('layouts.app')

@section('title', 'Events - Civic Spark')

@section('content')
<div class="container mx-auto py-8">
    <h1 class="text-4xl font-bold mb-8">Upcoming Events</h1>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($events as $event)
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <img src="{{ $event->image ?? 'https://via.placeholder.com/400x250' }}" 
                     alt="{{ $event->title }}" 
                     class="w-full h-48 object-cover">
                <div class="p-6">
                    <h3 class="text-xl font-semibold mb-2">{{ $event->title }}</h3>
                    <p class="text-gray-600 mb-4">{{ Str::limit($event->description, 150) }}</p>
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
    
    <div class="mt-8">
        {{ $events->links() }}
    </div>
</div>
@endsection
