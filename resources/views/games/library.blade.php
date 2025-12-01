<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Game Library') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                @if(!empty($purchasedGames) && count($purchasedGames) > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                        @foreach($purchasedGames as $game)
                            <div class="border rounded-lg p-4 shadow hover:shadow-md transition">
                                <h3 class="text-lg font-bold">
                                    {{ $game->title ?? 'Game Title' }}
                                </h3>

                                <p class="text-sm text-gray-600 mt-2">
                                    Purchased Game
                                </p>
                            </div>
                        @endforeach

                    </div>
                @else
                    <div class="text-center py-10">
                        <p class="text-gray-600 mb-4">
                            You haven't purchased any games yet.
                        </p>

                        <a href="{{ route('games.index') }}"
                           class="inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                            Browse Games
                        </a>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>