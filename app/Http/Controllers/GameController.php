<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class GameController extends Controller
{
    // Listar todos os jogos
    public function index(): JsonResponse
    {
        $games = Game::all();
        return response()->json([
            'success' => true,
            'data'    => $games,
        ]);
    }

    // Criar novo jogo
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'genre'        => 'required|string|max:100',
            'platform'     => 'required|string|max:100',
            'developer'    => 'required|string|max:255',
            'release_year' => 'required|integer',
            'description'  => 'nullable|string',
            'rating'       => 'nullable|numeric|min:0|max:10',
            'price'        => 'nullable|numeric|min:0',
        ]);

        $game = Game::create($validated);
        return response()->json([
            'success' => true,
            'message' => 'Jogo criado com sucesso.',
            'data'    => $game,
        ], 201);
    }

    // Visualizar um jogo
    public function show(int $id): JsonResponse
    {
        $game = Game::find($id);

        if (!$game) {
            return response()->json([
                'success' => false,
                'message' => 'Jogo não encontrado.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $game,
        ]);
    }

    // Editar um jogo
    public function update(Request $request, int $id): JsonResponse
    {
        $game = Game::find($id);

        if (!$game) {
            return response()->json([
                'success' => false,
                'message' => 'Jogo não encontrado.',
            ], 404);
        }

        $validated = $request->validate([
            'title'        => 'sometimes|string|max:255',
            'genre'        => 'sometimes|string|max:100',
            'platform'     => 'sometimes|string|max:100',
            'developer'    => 'sometimes|string|max:255',
            'release_year' => 'sometimes|integer',
            'description'  => 'nullable|string',
            'rating'       => 'nullable|numeric|min:0|max:10',
            'price'        => 'nullable|numeric|min:0',
        ]);

        $game->update($validated);
        return response()->json([
            'success' => true,
            'message' => 'Jogo atualizado com sucesso.',
            'data'    => $game->fresh(),
        ]);
    }

    // Excluir um jogo
    public function destroy(int $id): JsonResponse
    {
        $game = Game::find($id);

        if (!$game) {
            return response()->json([
                'success' => false,
                'message' => 'Jogo não encontrado.',
            ], 404);
        }

        $game->delete();
        return response()->json([
            'success' => true,
            'message' => 'Jogo excluído com sucesso.',
        ]);
    }
}