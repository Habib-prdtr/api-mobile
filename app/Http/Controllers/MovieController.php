<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class MovieController extends Controller
{
    // 🔹 GET - list movie (mobile)
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => Movie::orderBy('created_at', 'desc')->get()
        ], 200);
    }

    // 🔹 GET - detail movie (mobile)
    public function show($id)
    {
        $movie = Movie::find($id);

        if (!$movie) {
            return response()->json([
                'success' => false,
                'message' => 'Movie not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $movie
        ], 200);
    }

    // 🔹 POST - create movie (POSTMAN)
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'overview' => 'required|string',
            'poster' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'rating' => 'nullable|numeric|min:0|max:10',
            'genre' => 'nullable|string',
            'release_date' => 'nullable|date',
        ]);

        // simpan file poster
        $path = $request->file('poster')->store('movies', 'public');

        $movie = Movie::create([
            'title' => $request->title,
            'overview' => $request->overview,
            'poster_url' => asset('storage/'.$path),
            'rating' => $request->rating ?? 0,
            'genre' => $request->genre,
            'release_date' => $request->release_date,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Movie created',
            'data' => $movie
        ], 201);
    }


    // 🔹 PUT - update movie (POSTMAN)
    public function update(Request $request, $id)
    {
        $movie = Movie::find($id);

        if (!$movie) {
            return response()->json([
                'success' => false,
                'message' => 'Movie not found'
            ], 404);
        }

        $request->validate([
            'title' => 'sometimes|required|string',
            'overview' => 'sometimes|required|string',
            'poster' => 'sometimes|image|mimes:jpg,jpeg,png|max:2048',
            'rating' => 'nullable|numeric|min:0|max:10',
            'genre' => 'nullable|string',
            'release_date' => 'nullable|date',
        ]);

        $data = $request->only([
            'title',
            'overview',
            'rating',
            'genre',
            'release_date'
        ]);

        // kalau upload poster baru
        if ($request->hasFile('poster')) {

            // hapus poster lama
            if ($movie->poster_url) {
                $oldPath = str_replace(asset('storage').'/', '', $movie->poster_url);
                Storage::disk('public')->delete($oldPath);
            }

            // simpan poster baru
            $path = $request->file('poster')->store('movies', 'public');
            $data['poster_url'] = asset('storage/'.$path);
        }

        $movie->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Movie updated',
            'data' => $movie
        ], 200);
    }

    // 🔹 DELETE - delete movie (POSTMAN)
    public function destroy($id)
    {
        $movie = Movie::find($id);

        if (!$movie) {
            return response()->json([
                'success' => false,
                'message' => 'Movie not found'
            ], 404);
        }

        $movie->delete();

        return response()->json([
            'success' => true,
            'message' => 'Movie deleted'
        ], 200);
    }
}
