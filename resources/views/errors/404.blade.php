@extends('layouts.app')

@section('title', 'Page Not Found')

@section('content')
<div class="container mx-auto py-16 text-center">
    <h1 class="text-6xl font-bold text-gray-800 mb-4">404</h1>
    <h2 class="text-2xl font-semibold text-gray-600 mb-4">Page Not Found</h2>
    <p class="text-gray-500 mb-8">The page you're looking for doesn't exist.</p>
    <a href="{{ route('home') }}" class="bg-blue-500 text-white px-6 py-3 rounded-lg hover:bg-blue-600 transition">
        Go Home
    </a>
</div>
@endsection
