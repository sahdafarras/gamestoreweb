<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            🎮 Game Store
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Search & Filter Section -->
            <div class="mb-8 bg-white rounded-lg shadow p-6">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <!-- Search Bar -->
                    <div class="flex-1">
                        <input type="text" id="searchInput" placeholder="Search games..." 
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    
                    <!-- Genre Filter -->
                    <div class="flex gap-2 flex-wrap">
                        <button class="genre-filter px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition" data-genre="all">
                            All Games
                        </button>
                        @foreach($genres as $genre)
                        <button class="genre-filter px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition" data-genre="{{ $genre->id }}">
                            {{ $genre->name }}
                        </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Games Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6" id="gamesGrid">
                @forelse($games as $game)
                <div class="game-card bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition duration-300" 
                     data-genres="{{ $game->genres->pluck('id')->implode(',') }}"
                     data-title="{{ strtolower($game->title) }}">
                    <!-- Game Thumbnail -->
                    <div class="relative">
                        <img src="{{ asset('storage/' . $game->thumbnail) }}" 
                             alt="{{ $game->title }}" 
                             class="w-full h-48 object-cover">
                        
                        <!-- Price Badge -->
                        <div class="absolute top-3 right-3">
                            <span class="px-3 py-1 text-sm font-semibold rounded-full 
                                {{ $game->price == 0 ? 'bg-green-500 text-white' : 'bg-blue-500 text-white' }}">
                                {{ $game->price == 0 ? 'FREE' : 'Rp ' . number_format($game->price, 0, ',', '.') }}
                            </span>
                        </div>

                        <!-- Rating Badge -->
                        <div class="absolute top-3 left-3 bg-black bg-opacity-70 text-white px-2 py-1 rounded-full text-sm">
                            ⭐ {{ number_format($game->average_rating, 1) }}
                        </div>
                    </div>

                    <!-- Game Info -->
                    <div class="p-4">
                        <h3 class="font-bold text-lg text-gray-900 mb-2 truncate">{{ $game->title }}</h3>
                        
                        <!-- Genres -->
                        <div class="flex flex-wrap gap-1 mb-3">
                            @foreach($game->genres->take(2) as $genre)
                                <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded">
                                    {{ $genre->name }}
                                </span>
                            @endforeach
                            @if($game->genres->count() > 2)
                                <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded">
                                    +{{ $game->genres->count() - 2 }}
                                </span>
                            @endif
                        </div>

                        <!-- Game Stats -->
                        <div class="flex justify-between items-center text-sm text-gray-500 mb-4">
                            <span>v{{ $game->version }}</span>
                            <span>{{ number_format($game->size, 1) }} MB</span>
                            <span>{{ $game->download_count }} downloads</span>
                        </div>

                        <!-- Action Button -->
                        <a href="{{ route('games.show', $game) }}" 
                           class="block w-full bg-blue-600 text-white text-center py-2 rounded-lg hover:bg-blue-700 transition duration-200 font-medium">
                            View Details
                        </a>
                    </div>
                </div>
                @empty
                <div class="col-span-full text-center py-12">
                    <div class="text-gray-400 text-6xl mb-4">🎮</div>
                    <h3 class="text-xl font-semibold text-gray-600 mb-2">No Games Available</h3>
                    <p class="text-gray-500">Check back later for new games!</p>
                </div>
                @endforelse
            </div>

            <!-- Load More (optional) -->
            <div class="mt-8 text-center">
                <button id="loadMore" class="bg-gray-200 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-300 transition duration-200">
                    Load More Games
                </button>
            </div>
        </div>
    </div>

    <script>
    // Search Functionality
    document.getElementById('searchInput').addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const gameCards = document.querySelectorAll('.game-card');
        
        gameCards.forEach(card => {
            const title = card.getAttribute('data-title');
            if (title.includes(searchTerm)) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });

    // Genre Filter
    document.querySelectorAll('.genre-filter').forEach(button => {
        button.addEventListener('click', function() {
            const genreId = this.getAttribute('data-genre');
            
            // Update active button
            document.querySelectorAll('.genre-filter').forEach(btn => {
                btn.classList.remove('bg-blue-600', 'text-white');
                btn.classList.add('bg-gray-200', 'text-gray-700');
            });
            this.classList.remove('bg-gray-200', 'text-gray-700');
            this.classList.add('bg-blue-600', 'text-white');
            
            // Filter games
            const gameCards = document.querySelectorAll('.game-card');
            gameCards.forEach(card => {
                const cardGenres = card.getAttribute('data-genres').split(',');
                
                if (genreId === 'all' || cardGenres.includes(genreId)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });

    // Load More (simple version)
    document.getElementById('loadMore')?.addEventListener('click', function() {
        alert('Load more functionality would be implemented with pagination!');
    });
    </script>

    <style>
    .game-card {
        transition: all 0.3s ease;
    }
    .game-card:hover {
        transform: translateY(-5px);
    }
    </style>
</x-app-layout>