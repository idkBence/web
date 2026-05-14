<?php

namespace App\Http\Controllers;

use App\Models\Artist;
use Illuminate\Http\Request;

class ArtistController extends Controller
{
    public function index() {
        return response()->json(Artist::with('performances')->get(), 200);
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|min:3',
            'speciality' => 'required|string',
            'is_ready' => 'integer'
        ]);

        Artist::create($validated);

        return response()->json(['message' => 'Sikeres adatrögzítés!'], 201);
    }

    public function update(string $id) {
        $artist = Artist::findOrFail($id);
        $artist->update([
            'is_ready' => 0
        ]);
        
        return response()->json(['message' => 'Sikeres frissítés!'], 200);
    }
}
