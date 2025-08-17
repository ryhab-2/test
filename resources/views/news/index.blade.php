@extends('layouts.app')

@section('title', 'News - Civic Spark')

@section('content')
<div class="container mx-auto py-8">
    <h1 class="text-4xl font-bold mb-8">Latest News</h1>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($news as $newsItem)
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <img src="{{ $newsItem->image ?? 'https://via.placeholder.com/400x250' }}" 
                     alt="{{ $newsItem->title }}" 
                     class="w-full h-48 object-cover">
                <div class="p-6">
                    <h3 class="text-xl font-semibold mb-2">{{ $newsItem->title }}</h3>
                    <p class="text-gray-600 mb-4">{{ Str::limit($newsItem->excerpt ?? $newsItem->content, 150) }}</p>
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
    
    <div class="mt-8">
        {{ $news->links() }}
    </div>
</div>
@endsection
