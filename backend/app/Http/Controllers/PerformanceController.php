<?php

namespace App\Http\Controllers;

use App\Models\Performance;
use Illuminate\Http\Request;

class PerformanceController extends Controller
{
    public function index() {
        return response()->json(Performance::all(), 200);
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'artist_id' => 'required|exists:artists,id',
            'act_name' => 'required|string',
            'duration' => 'required|integer'
        ]);

        Performance::create($validated);

        return response()->json(['message' => 'Sikeres adatrögzítés!'], 201);
    }
}
