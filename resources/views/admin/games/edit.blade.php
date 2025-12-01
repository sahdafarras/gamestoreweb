@extends('layouts.admin')

@section('title', 'Edit Game: ' . $game->title)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Edit Game</h1>
        <p class="text-gray-600">Update the details for {{ $game->title }}</p>
    </div>

    <form action="{{ route('admin.games.update', $game) }}" method="POST" enctype="multipart/form-data" 
          class="bg-white rounded-lg shadow p-6 space-y-6">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Left Column -->
            <div class="space-y-6">
                <!-- Game Title -->
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Game Title *</label>
                    <input type="text" name="title" id="title" required
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           value="{{ old('title', $game->title) }}">
                    @error('title')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Price -->
                <div>
                    <label for="price" class="block text-sm font-medium text-gray-700 mb-2">Price (Rp) *</label>
                    <input type="number" name="price" id="price" step="0.01" min="0" required
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           value="{{ old('price', $game->price) }}">
                    @error('price')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Genres -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Genres *</label>
                    <div class="space-y-2 max-h-40 overflow-y-auto border border-gray-300 rounded-lg p-3">
                        @foreach($genres as $genre)
                            <label class="flex items-center space-x-3 p-2 hover:bg-gray-50 rounded">
                                <input type="checkbox" name="genres[]" value="{{ $genre->id }}"
                                       class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                       {{ in_array($genre->id, old('genres', $game->genres->pluck('id')->toArray())) ? 'checked' : '' }}>
                                <span class="text-sm text-gray-700">{{ $genre->name }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('genres')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Version & Size -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="version" class="block text-sm font-medium text-gray-700 mb-2">Version</label>
                        <input type="text" name="version" id="version"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               value="{{ old('version', $game->version) }}">
                    </div>
                    <div>
                        <label for="size" class="block text-sm font-medium text-gray-700 mb-2">Size (MB)</label>
                        <input type="number" name="size" id="size" step="0.1" min="0"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               value="{{ old('size', $game->size) }}">
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="space-y-6">
                <!-- Current Thumbnail -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Current Thumbnail</label>
                    <img src="{{ asset('storage/' . $game->thumbnail) }}" 
                         alt="{{ $game->title }}" 
                         class="h-32 w-32 object-cover rounded-lg border">
                </div>

                <!-- New Thumbnail -->
                <div>
                    <label for="thumbnail" class="block text-sm font-medium text-gray-700 mb-2">New Thumbnail</label>
                    <input type="file" name="thumbnail" id="thumbnail" accept="image/*"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <p class="text-xs text-gray-500 mt-1">Leave empty to keep current thumbnail</p>
                </div>

                <!-- Current Gallery -->
                @if($game->galleries->count() > 0)
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Current Gallery</label>
                    <div class="grid grid-cols-3 gap-2">
                        @foreach($game->galleries as $gallery)
                            <div class="relative">
                                <img src="{{ asset('storage/' . $gallery->image_path) }}" 
                                     alt="Gallery image" 
                                     class="h-20 w-full object-cover rounded-lg">
                                <button type="button" 
                                        onclick="deleteGalleryImage({{ $gallery->id }})"
                                        class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs">
                                    ×
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- New Gallery Images -->
                <div>
                    <label for="galleries" class="block text-sm font-medium text-gray-700 mb-2">Add More Gallery Images</label>
                    <input type="file" name="galleries[]" id="galleries" multiple accept="image/*"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <p class="text-xs text-gray-500 mt-1">Select additional images for the gallery</p>
                </div>
            </div>
        </div>

        <!-- Description -->
        <div>
            <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description *</label>
            <textarea name="description" id="description" rows="5" required
                      class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('description', $game->description) }}</textarea>
            @error('description')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Buttons -->
        <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
            <a href="{{ route('admin.games.show', $game) }}" 
               class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400 transition duration-200">
                Cancel
            </a>
            <button type="submit" 
                    class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition duration-200 flex items-center">
                <i class="fas fa-save mr-2"></i>Update Game
            </button>
        </div>
    </form>
</div>

<script>
function deleteGalleryImage(galleryId) {
    if (confirm('Are you sure you want to delete this gallery image?')) {
        fetch(`/admin/game-gallery/${galleryId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        }).then(response => {
            if (response.ok) {
                location.reload();
            }
        });
    }
}
</script>
@endsection