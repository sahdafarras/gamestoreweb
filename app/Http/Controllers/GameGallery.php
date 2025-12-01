<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Genre;
use App\Models\Purchase;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GameController extends Controller
{
    // Index - Browse semua game (user view)
    public function index()
    {
        $games = Game::with('genres')->where('is_active', true)->latest()->get();
        $genres = Genre::all();
        
        return view('games.index', compact('games', 'genres'));
    }

    // Show - Detail game
    public function show(Game $game)
    {
        $game->load('genres', 'galleries', 'ratings');
        
        // Cek apakah user sudah beli/download game ini
        $hasPurchased = Auth::check() ? 
            Purchase::where('user_id', Auth::id())
                   ->where('game_id', $game->id)
                   ->exists() : false;
        
        // Cek apakah user sudah kasih rating
        $userRating = Auth::check() ? 
            Rating::where('user_id', Auth::id())
                  ->where('game_id', $game->id)
                  ->first() : null;

        return view('games.show', compact('game', 'hasPurchased', 'userRating'));
    }

    // Download game
    public function download(Game $game)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Cek apakah sudah pernah download
        $existingPurchase = Purchase::where('user_id', Auth::id())
                                   ->where('game_id', $game->id)
                                   ->first();

        if ($existingPurchase) {
            return redirect()->back()->with('error', 'You already have this game!');
        }

        try {
            // Record purchase
            Purchase::create([
                'user_id' => Auth::id(),
                'game_id' => $game->id,
                'amount' => $game->price,
                'status' => 'completed',
                'downloaded_at' => now()
            ]);

            // Update download count
            $game->increment('download_count');

            return redirect()->back()->with('success', 'Game berhasil diinstall!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi error: ' . $e->getMessage());
        }
    }

    // Simulate payment untuk game berbayar
    public function payment(Request $request, Game $game)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $request->validate([
            'amount' => 'required|numeric'
        ]);

        // Validasi nominal payment
        if ($request->amount != $game->price) {
            return redirect()->back()->with('error', 'Nominal pembayaran harus tepat Rp ' . number_format($game->price, 0, ',', '.'));
        }

        try {
            // Record purchase dengan payment
            Purchase::create([
                'user_id' => Auth::id(),
                'game_id' => $game->id,
                'amount' => $game->price,
                'payment_method' => $request->payment_method ?? 'simulation',
                'status' => 'completed',
                'paid_at' => now(),
                'downloaded_at' => now()
            ]);

            // Update download count
            $game->increment('download_count');

            return redirect()->back()->with('success', 'Pembayaran berhasil! Game berhasil diinstall.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi error: ' . $e->getMessage());
        }
    }

    // Submit rating
    public function rate(Request $request, Game $game)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $request->validate([
            'rating' => 'required|integer|between:1,5',
            'review' => 'nullable|string|max:500'
        ]);

        try {
            // Cek apakah sudah pernah rate
            $existingRating = Rating::where('user_id', Auth::id())
                                   ->where('game_id', $game->id)
                                   ->first();

            if ($existingRating) {
                // Update existing rating
                $existingRating->update([
                    'rating' => $request->rating,
                    'review' => $request->review
                ]);
            } else {
                // Create new rating
                Rating::create([
                    'user_id' => Auth::id(),
                    'game_id' => $game->id,
                    'rating' => $request->rating,
                    'review' => $request->review
                ]);
            }

            // Update game average rating
            $this->updateGameRating($game);

            return redirect()->back()->with('success', 'Rating berhasil disimpan!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi error: ' . $e->getMessage());
        }
    }

    // Helper method untuk update average rating
    private function updateGameRating(Game $game)
    {
        $ratings = Rating::where('game_id', $game->id)->get();
        
        if ($ratings->count() > 0) {
            $averageRating = $ratings->avg('rating');
            $game->update([
                'average_rating' => round($averageRating, 2),
                'total_ratings' => $ratings->count()
            ]);
        }
    }

    // User library - game yang sudah diinstall
    public function library()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $purchases = Purchase::with('game.genres')
                            ->where('user_id', Auth::id())
                            ->latest()
                            ->get();

        return view('games.library', compact('purchases'));
    }
}