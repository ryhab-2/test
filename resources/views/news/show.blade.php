@extends('layouts.app')

@section('title', $news->title)

@section('content')
<div class="container mx-auto py-8">
    <h1 class="text-4xl font-bold mb-4">{{ $news->title }}</h1>
    <img src="{{ $news->image ?? 'https://via.placeholder.com/800x400' }}" 
         alt="{{ $news->title }}" 
         class="w-full h-64 object-cover mb-4">
    <p class="text-gray-700 mb-4">By {{ $news->author ?? 'Civic Spark Team' }} | {{ $news->published_at->format('M d, Y') }}</p>
    <div class="prose max-w-none">
        {!! $news->content !!}
    </div>
    <a href="{{ route('news.index') }}" class="text-blue-600 hover:text-blue-800">Back to News</a>
</div>
@endsection
