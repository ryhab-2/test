@extends('layouts.app')

@section('title', 'Projects - Civic Spark')

@section('content')
<div class="container mx-auto py-8">
    <h1 class="text-4xl font-bold mb-8">Our Projects</h1>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($projects as $project)
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <img src="{{ $project->image ?? 'https://via.placeholder.com/400x250' }}" 
                     alt="{{ $project->title }}" 
                     class="w-full h-48 object-cover">
                <div class="p-6">
                    <h3 class="text-xl font-semibold mb-2">{{ $project->title }}</h3>
                    <p class="text-gray-600 mb-4">{{ Str::limit($project->description, 150) }}</p>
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
@endsection
