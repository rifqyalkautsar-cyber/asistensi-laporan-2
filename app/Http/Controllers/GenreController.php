<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use Illuminate\Http\Request;

class GenreController extends Controller
{
    public function index() {
        return response()->json(Genre::all(), 200);
    }
    public function store(Request $request) {
        return response()->json(Genre::create($request->all()), 201);
    }
    public function show(string $id) {
        $genre = Genre::find($id);
        return $genre ? response()->json($genre, 200) : response()->json(['message' => 'Not found'], 404);
    }
    public function update(Request $request, string $id) {
        $genre = Genre::find($id);
        if($genre) {
            $genre->update($request->all());
            return response()->json($genre, 200);
        }
        return response()->json(['message' => 'Not found'], 404);
    }
    public function destroy(string $id) {
        $genre = Genre::find($id);
        if($genre) {
            $genre->delete();
            return response()->json(['message' => 'Deleted'], 200);
        }
        return response()->json(['message' => 'Not found'], 404);
    }
}   