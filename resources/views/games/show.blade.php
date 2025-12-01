<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <a href="{{ route('dashboard') }}" class="flex items-center text-white font-bold text-xl gradient-text">
                    <span class="bg-gradient-to-r from-purple-400 to-pink-500 p-2 rounded-lg mr-3 shadow-lg">
                        <i class="fas fa-gamepad"></i>
                    </span>
                    🎮 Game Store
                </a>
                <nav class="ml-10 flex space-x-6">
                    <a href="{{ route('games.index') }}" class="text-white hover:text-purple-200 font-semibold transition-colors duration-200">
                        <i class="fas fa-compass mr-2"></i>Browse
                    </a>
                    <a href="{{ route('library.index') }}" class="text-white hover:text-purple-200 font-semibold transition-colors duration-200">
                        <i class="fas fa-gamepad mr-2"></i>My Library
                    </a>
                </nav>
            </div>
            
            <!-- User Menu -->
            <div class="flex items-center space-x-4">
                <div class="relative">
                    <input type="text" placeholder="Search games..." 
                           class="bg-white bg-opacity-20 text-white placeholder-white placeholder-opacity-70 rounded-full px-4 py-2 pl-10 focus:outline-none focus:ring-2 focus:ring-white focus:ring-opacity-50 transition-all duration-300 w-64">
                    <i class="fas fa-search absolute left-3 top-3 text-white opacity-70"></i>
                </div>
                
                <!-- User Avatar -->
                <div class="relative">
                    <button class="flex items-center space-x-2 text-white hover:text-purple-200 transition-colors duration-200">
                        <div class="w-10 h-10 bg-gradient-to-r from-purple-400 to-pink-500 rounded-full flex items-center justify-center font-bold text-white shadow-lg">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <span class="font-semibold">{{ Auth::user()->name }}</span>
                        <i class="fas fa-chevron-down text-sm"></i>
                    </button>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Page Header -->
            <div class="mb-8">
                <h1 class="text-4xl font-bold text-white mb-2">Browse Games</h1>
                <p class="text-white text-opacity-80 text-lg">Discover amazing games to play</p>
            </div>

            <!-- Filters Section -->
            <div class="game-card mb-8">
                <div class="p-6">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between space-y-4 lg:space-y-0">
                        <!-- Filter Tabs -->
                        <div class="flex space-x-4 overflow-x-auto pb-2">
                            <button class="filter-tab active bg-gradient-to-r from-purple-500 to-pink-500 text-white px-6 py-2 rounded-full font-semibold whitespace-nowrap transition-all duration-300">
                                All Games
                            </button>
                            <button class="filter-tab bg-gray-200 text-gray-700 px-6 py-2 rounded-full font-semibold hover:bg-gray-300 whitespace-nowrap transition-all duration-300">
                                Action
                            </button>
                            <button class="filter-tab bg-gray-200 text-gray-700 px-6 py-2 rounded-full font-semibold hover:bg-gray-300 whitespace-nowrap transition-all duration-300">
                                Adventure
                            </button>
                            <button class="filter-tab bg-gray-200 text-gray-700 px-6 py-2 rounded-full font-semibold hover:bg-gray-300 whitespace-nowrap transition-all duration-300">
                                RPG
                            </button>
                            <button class="filter-tab bg-gray-200 text-gray-700 px-6 py-2 rounded-full font-semibold hover:bg-gray-300 whitespace-nowrap transition-all duration-300">
                                Strategy
                            </button>
                            <button class="filter-tab bg-gray-200 text-gray-700 px-6 py-2 rounded-full font-semibold hover:bg-gray-300 whitespace-nowrap transition-all duration-300">
                                Free to Play
                            </button>
                        </div>

                        <!-- Sort Options -->
                        <div class="flex items-center space-x-4">
                            <span class="text-gray-600 font-medium">Sort by:</span>
                            <select class="bg-white border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all duration-300">
                                <option>Popular</option>
                                <option>Newest</option>
                                <option>Highest Rated</option>
                                <option>Price: Low to High</option>
                                <option>Price: High to Low</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Games Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($games as $game)
                <div class="game-card group hover:transform hover:scale-105 transition-all duration-300">
                    <div class="relative overflow-hidden rounded-t-2xl">
                        <img src="{{ asset('storage/' . $game->thumbnail) }}" 
                             alt="{{ $game->title }}" 
                             class="w-full h-48 object-cover group-hover:scale-110 transition-transform duration-500">
                        
                        <!-- Price Tag -->
                        <div class="absolute top-3 right-3">
                            <span class="{{ $game->price == 0 ? 'bg-gradient-to-r from-green-400 to-green-600' : 'bg-gradient-to-r from-purple-500 to-pink-500' }} text-white px-3 py-1 rounded-full text-sm font-bold shadow-lg">
                                {{ $game->price == 0 ? 'FREE' : 'Rp ' . number_format($game->price, 0, ',', '.') }}
                            </span>
                        </div>

                        <!-- Rating -->
                        <div class="absolute bottom-3 left-3 bg-black bg-opacity-70 text-white px-3 py-1 rounded-full text-sm font-semibold">
                            <i class="fas fa-star text-yellow-400 mr-1"></i>
                            {{ number_format($game->average_rating, 1) }}
                        </div>
                    </div>

                    <div class="p-5">
                        <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-purple-600 transition-colors duration-300">
                            {{ $game->title }}
                        </h3>
                        
                        <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                            {{ Str::limit($game->description, 80) }}
                        </p>

                        <!-- Genres -->
                        <div class="flex flex-wrap gap-2 mb-4">
                            @foreach($game->genres->take(2) as $genre)
                                <span class="genre-tag text-xs">
                                    {{ $genre->name }}
                                </span>
                            @endforeach
                            @if($game->genres->count() > 2)
                                <span class="bg-gray-200 text-gray-700 px-2 py-1 rounded-full text-xs">
                                    +{{ $game->genres->count() - 2 }}
                                </span>
                            @endif
                        </div>

                        <!-- Game Info -->
                        <div class="flex justify-between items-center text-sm text-gray-500 mb-4">
                            <div class="flex items-center">
                                <i class="fas fa-download mr-1"></i>
                                <span>{{ $game->download_count }}</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-weight mr-1"></i>
                                <span>{{ number_format($game->size, 1) }} MB</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-code-branch mr-1"></i>
                                <span>v{{ $game->version }}</span>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex space-x-2">
                            @if($game->price == 0)
                                <form action="{{ route('games.download', $game) }}" method="POST" class="flex-1">
                                    @csrf
                                    <button type="submit" 
                                            class="w-full bg-gradient-to-r from-green-400 to-green-600 text-white py-2 rounded-lg font-semibold hover:from-green-500 hover:to-green-700 transition-all duration-300 action-btn text-sm">
                                        <i class="fas fa-download mr-1"></i>Install
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('games.show', $game) }}" 
                                   class="flex-1 bg-gradient-to-r from-blue-400 to-cyan-500 text-white py-2 rounded-lg font-semibold hover:from-blue-500 hover:to-cyan-600 transition-all duration-300 action-btn text-sm text-center block">
                                    <i class="fas fa-shopping-cart mr-1"></i>Buy Now
                                </a>
                            @endif
                            
                            <button class="bg-gray-200 text-gray-700 p-2 rounded-lg hover:bg-gray-300 transition-colors duration-300">
                                <i class="fas fa-heart"></i>
                            </button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Load More Button -->
            <div class="text-center mt-8">
                <button class="bg-gradient-to-r from-purple-500 to-pink-500 text-white px-8 py-3 rounded-full font-bold hover:from-purple-600 hover:to-pink-600 transition-all duration-300 action-btn">
                    <i class="fas fa-sync-alt mr-2"></i>Load More Games
                </button>
            </div>

            <!-- Featured Games Section -->
            <div class="mt-12">
                <h2 class="text-3xl font-bold text-white mb-6">Featured Games</h2>
                <div class="game-card p-6">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        @foreach($featuredGames as $featuredGame)
                        <div class="bg-gradient-to-r from-purple-50 to-pink-50 rounded-2xl p-6 flex items-center space-x-4 group hover:shadow-lg transition-all duration-300">
                            <img src="{{ asset('storage/' . $featuredGame->thumbnail) }}" 
                                 alt="{{ $featuredGame->title }}" 
                                 class="w-20 h-20 object-cover rounded-xl group-hover:scale-110 transition-transform duration-300">
                            <div class="flex-1">
                                <h3 class="text-lg font-bold text-gray-800 mb-1">{{ $featuredGame->title }}</h3>
                                <div class="flex items-center space-x-4 text-sm text-gray-600 mb-2">
                                    <span class="flex items-center">
                                        <i class="fas fa-star text-yellow-400 mr-1"></i>
                                        {{ number_format($featuredGame->average_rating, 1) }}
                                    </span>
                                    <span class="flex items-center">
                                        <i class="fas fa-download mr-1"></i>
                                        {{ $featuredGame->download_count }}
                                    </span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="{{ $featuredGame->price == 0 ? 'text-green-600' : 'text-purple-600' }} font-bold">
                                        {{ $featuredGame->price == 0 ? 'FREE' : 'Rp ' . number_format($featuredGame->price, 0, ',', '.') }}
                                    </span>
                                    <a href="{{ route('games.show', $featuredGame) }}" 
                                       class="bg-gradient-to-r from-purple-500 to-pink-500 text-white px-4 py-1 rounded-full text-sm font-semibold hover:from-purple-600 hover:to-pink-600 transition-all duration-300">
                                        View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .filter-tab.active {
            box-shadow: 0 4px 15px rgba(168, 85, 247, 0.4);
        }
        
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .game-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.3);
            transition: all 0.3s ease;
        }
        
        .game-card:hover {
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }
        
        .genre-tag {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
            border-radius: 15px;
            padding: 4px 12px;
            font-weight: 600;
            font-size: 0.7rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        
        .action-btn {
            transition: all 0.3s ease;
            border-radius: 12px;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>

    <script>
        // Filter tabs functionality
        document.querySelectorAll('.filter-tab').forEach(tab => {
            tab.addEventListener('click', function() {
                // Remove active class from all tabs
                document.querySelectorAll('.filter-tab').forEach(t => {
                    t.classList.remove('active', 'bg-gradient-to-r', 'from-purple-500', 'to-pink-500', 'text-white');
                    t.classList.add('bg-gray-200', 'text-gray-700');
                });
                
                // Add active class to clicked tab
                this.classList.remove('bg-gray-200', 'text-gray-700');
                this.classList.add('active', 'bg-gradient-to-r', 'from-purple-500', 'to-pink-500', 'text-white');
            });
        });

        // Add hover effects to game cards
        document.addEventListener('DOMContentLoaded', function() {
            const gameCards = document.querySelectorAll('.game-card');
            gameCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px)';
                });
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
        });
    </script>
</x-app-layout>