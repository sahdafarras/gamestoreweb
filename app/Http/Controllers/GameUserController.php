<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Genre;
use Illuminate\Http\Request;

class GameUserController extends Controller
{
    /**
     * My Library (user's purchased games)
     * (tetap seperti semula)
     */
    public function library()
    {
        return view('games.library');
    }

    /**
     * Game Store (list semua game yang dipublish)
     */
    public function index()
    {
        // Gunakan kolom 'is_active' yang ada di database
        $games = Game::with('genres')
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->get();

        $genres = Genre::orderBy('name')->get();

        return view('games.index', compact('games', 'genres'));
    }

    /**
     * Show detail game untuk user
     *
     * Route model binding otomatis akan inject Game $game karena di web.php route pakai {game}
     */
    public function show(Game $game)
    {
        // Eager load genres & other relations jika perlu
        $game->load('genres');

        return view('games.show', compact('game'));
    }

    /**
     * Download (simple stub)
     * - Saat diimplementasikan, tambahkan permission/ownership checks jika perlu
     */
    public function download(Game $game)
    {
        // contoh sederhana: kembalikan teks / redirect ke file download
        // nanti gantikan dengan logic storage/download nyata
        return response()->json([
            'message' => "Download started for game id: {$game->id}",
            'game' => $game->only(['id', 'title'])
        ]);
    }

    /**
     * Payment (simple stub)
     */
    public function payment(Game $game)
    {
        // implementasi payment akan berbeda — ini cuma placeholder
        return response()->json([
            'message' => "Initiate payment for game id: {$game->id}",
            'game' => $game->only(['id', 'title', 'price'])
        ]);
    }

    /**
     * Rate game (simple stub)
     */
    public function rate(Request $request, Game $game)
    {
        // contoh: validasi rating
        $data = $request->validate([
            'rating' => 'required|numeric|min:0|max:5',
            'comment' => 'nullable|string|max:1000'
        ]);

        // placeholder: save rating logic belum diimplementasikan
        // nanti kamu simpan ke model Rating atau pivot table
        return response()->json([
            'message' => "Received rating for game id: {$game->id}",
            'rating' => $data
        ]);
    }
}