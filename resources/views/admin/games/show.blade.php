@extends('layouts.admin')

@section('title', $game->title)

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ $game->title }}</h1>
            <p class="text-gray-600">Game Details</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('admin.games.edit', $game) }}" 
               class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition duration-200 flex items-center">
                <i class="fas fa-edit mr-2"></i>Edit Game
            </a>
            <a href="{{ route('admin.games.index') }}" 
               class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-200 flex items-center">
                <i class="fas fa-arrow-left mr-2"></i>Back to List
            </a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="p-6">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Main Info -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Game Header -->
                    <div class="flex items-start space-x-6">
                        <img src="{{ asset('storage/' . $game->thumbnail) }}" 
                             alt="{{ $game->title }}" 
                             class="w-32 h-32 rounded-lg object-cover shadow-md">
                        <div class="flex-1">
                            <h2 class="text-2xl font-bold text-gray-900">{{ $game->title }}</h2>
                            <div class="mt-3 space-y-2">
                                <div class="flex items-center">
                                    <span class="font-semibold text-gray-700 w-24">Price:</span>
                                    <span class="px-3 py-1 text-sm font-medium rounded-full 
                                        {{ $game->price == 0 ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                                        {{ $game->price == 0 ? 'FREE' : 'Rp ' . number_format($game->price, 0, ',', '.') }}
                                    </span>
                                </div>
                                <div class="flex items-center">
                                    <span class="font-semibold text-gray-700 w-24">Version:</span>
                                    <span class="text-gray-900">{{ $game->version }}</span>
                                </div>
                                <div class="flex items-center">
                                    <span class="font-semibold text-gray-700 w-24">Size:</span>
                                    <span class="text-gray-900">{{ number_format($game->size, 1) }} MB</span>
                                </div>
                                <div class="flex items-center">
                                    <span class="font-semibold text-gray-700 w-24">Downloads:</span>
                                    <span class="text-gray-900 font-medium">{{ $game->download_count }}</span>
                                </div>
                                <div class="flex items-center">
                                    <span class="font-semibold text-gray-700 w-24">Rating:</span>
                                    <div class="flex items-center">
                                        <i class="fas fa-star text-yellow-400 mr-1"></i>
                                        <span class="text-gray-900 font-medium">{{ number_format($game->average_rating, 1) }}</span>
                                        <span class="text-gray-500 ml-2">({{ $game->total_ratings }} reviews)</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Genres -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Genres</h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach($game->genres as $genre)
                                <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-medium">
                                    {{ $genre->name }}
                                </span>
                            @endforeach
                        </div>
                    </div>

                    <!-- Description -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Description</h3>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <p class="text-gray-700 whitespace-pre-line leading-relaxed">{{ $game->description }}</p>
                        </div>
                    </div>
                </div>

                <!-- Gallery & Stats -->
                <div class="space-y-6">
                    <!-- Gallery -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Gallery</h3>
                        <div class="grid grid-cols-2 gap-3">
                            @foreach($game->galleries as $gallery)
                                <img src="{{ asset('storage/' . $gallery->image_path) }}" 
                                     alt="Gallery image" 
                                     class="w-full h-24 object-cover rounded-lg shadow-md hover:shadow-lg transition duration-200 cursor-pointer">
                            @endforeach
                            @if($game->galleries->isEmpty())
                                <div class="col-span-2 text-center py-8 text-gray-500">
                                    <i class="fas fa-images text-3xl mb-2"></i>
                                    <p>No gallery images</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Game Stats -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h3 class="font-semibold text-gray-900 mb-3">Game Statistics</h3>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Status:</span>
                                <span class="font-medium {{ $game->is_active ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $game->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Created:</span>
                                <span class="font-medium">{{ $game->created_at->format('M d, Y') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Last Updated:</span>
                                <span class="font-medium">{{ $game->updated_at->format('M d, Y') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection