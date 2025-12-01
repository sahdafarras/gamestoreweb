<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 text-center">
                    @if(Auth::user()->email === 'admin@gmail.com')
                        <!-- Admin Dashboard -->
                        <h3 class="text-2xl font-bold mb-4">👋 Welcome Admin!</h3>
                        <p class="text-gray-600 mb-6">Manage your game store from the admin panel.</p>
                        <a href="{{ route('admin.games.index') }}" 
                           class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition duration-200 inline-block">
                            📊 Manage Games
                        </a>
                    @else
                        <!-- User Dashboard -->
                        <h3 class="text-2xl font-bold mb-4">🎮 Welcome to Game Store!</h3>
                        <p class="text-gray-600 mb-6">Discover and download amazing games.</p>
                        <div class="space-x-4">
                            <a href="{{ route('games.index') }}" 
                               class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition duration-200 inline-block">
                                🏪 Browse Games
                            </a>
                            <a href="{{ route('games.library') }}" 
                               class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition duration-200 inline-block">
                                📚 My Library
                            </a>
                        </div>
                        
                        <!-- Quick Stats (jika ada data) -->
                      @php
                        $userGamesCount = Auth::user()->purchases?->count() ?? 0;
                        $userRatingsCount = Auth::user()->ratings?->count() ?? 0;
                      @endphp
                        @if($userGamesCount > 0)
                        <div class="mt-8 grid grid-cols-2 gap-4 max-w-md mx-auto">
                            <div class="bg-blue-50 rounded-lg p-4">
                                <div class="text-2xl font-bold text-blue-600">{{ $userGamesCount }}</div>
                                <div class="text-sm text-blue-800">Games Owned</div>
                            </div>
                            <div class="bg-green-50 rounded-lg p-4">
                                <div class="text-2xl font-bold text-green-600">{{ $userRatingsCount }}</div>
                                <div class="text-sm text-green-800">Games Rated</div>
                            </div>
                        </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>