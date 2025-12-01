<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\Genre;
use App\Models\GameGallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GameController extends Controller
{
    // Helper method untuk cek admin
    private function checkAdmin()
    {
        if (auth()->user()->email !== 'admin@gmail.com') {
            abort(403, 'Unauthorized access.');
        }
    }

    // Index - List semua game
    public function index()
    {
        $this->checkAdmin();
        $games = Game::with('genres')->latest()->get();
        return view('admin.games.game-list', compact('games'));
    }

    // Create - Form tambah game
    public function create()
    {
        $genres = \App\Models\Genre::all();

    return view('admin.games.create', compact('genres'));
    }

    // Store - Simpan game baru
    public function store(Request $request)
    {
        $this->checkAdmin();
        
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'thumbnail' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'genres' => 'required|array',
            'genres.*' => 'exists:genres,id',
            'galleries.*' => 'image|mimes:jpeg,png,jpg|max:2048',
            'version' => 'sometimes|string',
            'size' => 'sometimes|numeric|min:0'
        ]);

        try {
            // Upload thumbnail
            $thumbnailPath = $request->file('thumbnail')->store('game-thumbnails', 'public');

            // Create game
            $game = Game::create([
                'title' => $request->title,
                'description' => $request->description,
                'price' => $request->price,
                'thumbnail' => $thumbnailPath,
                'size' => $request->size ?? 0,
                'version' => $request->version ?? '1.0.0',
                'is_active' => true
            ]);

            // Attach genres
            $game->genres()->attach($request->genres);

            // Upload multiple galleries
            if ($request->hasFile('galleries')) {
                foreach ($request->file('galleries') as $key => $file) {
                    $galleryPath = $file->store('game-galleries', 'public');
                    GameGallery::create([
                        'game_id' => $game->id,
                        'image_path' => $galleryPath,
                        'order' => $key
                    ]);
                }
            }

            return redirect()->route('admin.games.index')->with('success', 'Game berhasil ditambahkan!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi error: ' . $e->getMessage())->withInput();
        }
    }

    // Show - Detail game
    public function show(Game $game)
    {
        $this->checkAdmin();
        $game->load('genres', 'galleries');
        return view('admin.games.show', compact('game'));
    }

    // Edit - Form edit game
    public function edit(Game $game)
    {
        $this->checkAdmin();
        $genres = Genre::all();
        $game->load('genres', 'galleries');
        return view('admin.games.edit', compact('game', 'genres'));
    }

    // Update - Update game
    public function update(Request $request, Game $game)
    {
        $this->checkAdmin();
        
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'thumbnail' => 'sometimes|image|mimes:jpeg,png,jpg|max:2048',
            'genres' => 'required|array',
            'genres.*' => 'exists:genres,id',
            'galleries.*' => 'sometimes|image|mimes:jpeg,png,jpg|max:2048',
            'version' => 'sometimes|string',
            'size' => 'sometimes|numeric|min:0'
        ]);

        try {
            // Update thumbnail jika ada
            if ($request->hasFile('thumbnail')) {
                // Delete old thumbnail
                Storage::disk('public')->delete($game->thumbnail);
                
                // Upload new thumbnail
                $thumbnailPath = $request->file('thumbnail')->store('game-thumbnails', 'public');
                $game->thumbnail = $thumbnailPath;
            }

            // Update game data
            $game->update([
                'title' => $request->title,
                'description' => $request->description,
                'price' => $request->price,
                'size' => $request->size ?? $game->size,
                'version' => $request->version ?? $game->version,
                'thumbnail' => $game->thumbnail // sudah diupdate di atas jika ada
            ]);

            // Sync genres
            $game->genres()->sync($request->genres);

            // Upload new gallery images
            if ($request->hasFile('galleries')) {
                foreach ($request->file('galleries') as $key => $file) {
                    $galleryPath = $file->store('game-galleries', 'public');
                    GameGallery::create([
                        'game_id' => $game->id,
                        'image_path' => $galleryPath,
                        'order' => $game->galleries->count() + $key
                    ]);
                }
            }

            return redirect()->route('admin.games.show', $game)->with('success', 'Game berhasil diupdate!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi error: ' . $e->getMessage())->withInput();
        }
    }

    // Destroy - Hapus game
    public function destroy(Game $game)
    {
        $this->checkAdmin();
        
        try {
            // Hapus file dari storage
            Storage::disk('public')->delete($game->thumbnail);
            
            foreach ($game->galleries as $gallery) {
                Storage::disk('public')->delete($gallery->image_path);
            }

            // Hapus relationships
            $game->genres()->detach();
            
            // Hapus galleries
            $game->galleries()->delete();
            
            // Hapus game
            $game->delete();

            return redirect()->route('admin.games.index')->with('success', 'Game berhasil dihapus!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi error: ' . $e->getMessage());
        }
    }
}