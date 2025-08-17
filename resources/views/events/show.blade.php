@extends('layouts.app')

@section('title', $event->title)

@section('content')
<div class="container mx-auto py-8">
    <h1 class="text-4xl font-bold mb-4">{{ $event->title }}</h1>
    <img src="{{ $event->image ?? 'https://via.placeholder.com/800x400' }}" 
         alt="{{ $event->title }}" 
         class="w-full h-64 object-cover mb-4">
    <p class="text-gray-700 mb-4">{{ $event->description }}</p>
    <p class="text-sm text-gray-500">Location: {{ $event->location }}</p>
    <p class="text-sm text-gray-500">Date: {{ $event->start_date->format('M d, Y') }}</p>
    <a href="{{ route('events.index') }}" class="text-blue-600 hover:text-blue-800">Back to Events</a>
</div>
@endsection
