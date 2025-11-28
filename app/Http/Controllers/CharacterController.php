<?php

namespace App\Http\Controllers;

use App\Models\Character;
use Illuminate\Http\Request;

class CharacterController extends Controller
{
    public function index()
    {
        return Character::all();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'movie_or_series' => 'required|string',
            'picture' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        return Character::create($data);
    }

    public function show(Character $character)
    {
        return $character;
    }

    public function update(Request $request, Character $character)
    {
        $character->update($request->all());
        return $character;
    }

    public function destroy(Character $character)
    {
        $character->delete();
        return response()->json(['message' => 'Character deleted']);
    }
}
