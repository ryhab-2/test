@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')
<div class="container mx-auto">
    <h1 class="text-4xl font-bold mb-4">Contact Us</h1>
    <form action="{{ route('contact') }}" method="POST" class="bg-white p-6 rounded shadow transition duration-300 ease-in-out transform hover:scale-105">
        @csrf
        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
            <input type="text" name="name" id="name" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-opacity-50 transition duration-300 ease-in-out transform hover:scale-105 hover:bg-gray-100">
        </div>
        <div class="mb-4">
            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
            <input type="email" name="email" id="email" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-opacity-50 transition duration-300 ease-in-out transform hover:scale-105">
        </div>
        <div class="mb-4">
            <label for="phone" class="block text-sm font-medium text-gray-700">Phone (optional)</label>
            <input type="text" name="phone" id="phone" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-opacity-50 transition duration-300 ease-in-out transform hover:scale-105">
        </div>
        <div class="mb-4">
            <label for="message" class="block text-sm font-medium text-gray-700">Message</label>
            <textarea name="message" id="message" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-opacity-50 transition duration-300 ease-in-out transform hover:scale-105"></textarea>
        </div>
        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded transition duration-300 ease-in-out transform hover:scale-105">Send Message</button>
    </form>
</div>
@endsection
