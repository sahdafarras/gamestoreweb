<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;

class GameUserController extends Controller
{
    /**
     * Halaman Library User
     */
    public function library()
    {
        return view('games.library');
    }

    /**
     * Halaman Browse Game (public)
     */
    public function index()
    {
        $games = Game::where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('games.index', compact('games'));
    }

    /**
     * Halaman Detail Game (public)
     */
    public function show(Game $game)
    {
        return view('games.show', compact('game'));
    }

    /**
     * Download game
     */
    public function download(Game $game)
    {
        return response()->json([
            'message' => "Download started for game id: {$game->id}",
        ]);
    }

    /**
     * Payment game
     */
    public function payment(Game $game)
    {
        return response()->json([
            'message' => "Initiate payment for: {$game->title}",
        ]);
    }

    /**
     * Rate game
     */
    public function rate(Request $request, Game $game)
    {
        $data = $request->validate([
            'rating' => 'required|numeric|min:0|max:5',
            'comment' => 'nullable|string|max:500',
        ]);

        return response()->json([
            'message' => "Rating received.",
            'rating' => $data,
        ]);
    }
}
