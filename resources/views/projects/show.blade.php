@extends('layouts.app')

@section('title', $project->title)

@section('content')
<div class="container mx-auto py-8">
    <h1 class="text-4xl font-bold mb-4">{{ $project->title }}</h1>
    <img src="{{ $project->image ?? 'https://via.placeholder.com/800x400' }}" 
         alt="{{ $project->title }}" 
         class="w-full h-64 object-cover mb-4">
    <p class="text-gray-700 mb-4">{{ $project->description }}</p>
    <p class="text-sm text-gray-500">Location: {{ $project->location }}</p>
    <p class="text-sm text-gray-500">Volunteers Needed: {{ $project->volunteers_needed }}</p>
    <p class="text-sm text-gray-500">Volunteers Joined: {{ $project->volunteers_joined }}</p>
    <a href="{{ route('projects.index') }}" class="text-blue-600 hover:text-blue-800">Back to Projects</a>
</div>
@endsection
