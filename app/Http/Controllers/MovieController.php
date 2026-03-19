<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;


class MovieController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => Movie::orderBy('created_at', 'desc')->get()
        ], 200);
    }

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

    public function store(Request $request)
    {
        Log::info($request->all());

        $request->validate([
            'title' => 'required|string',
            'overview' => 'required|string',
            'poster' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'rating' => 'nullable|numeric|min:0|max:10',
            'genre' => 'nullable|string',
            'release_date' => 'nullable|date',
            'video' => 'nullable|file|mimetypes:video/mp4,video/webm,video/ogg|max:51200'
        ]);


        // simpan poster ke public/movies
        $fileName = time() . '_' . $request->file('poster')->getClientOriginalName();

        $request->file('poster')->move(
            public_path('movies'),
            $fileName
        );

        $videoPath = null;

        if ($request->hasFile('video')) {
            $videoName = time() . '_' . $request->file('video')->getClientOriginalName();

            $request->file('video')->move(
                public_path('movies/videos'),
                $videoName
            );

            $videoPath = 'movies/videos/' . $videoName;
        }


        $movie = Movie::create([
            'title' => $request->title,
            'overview' => $request->overview,
            'poster_url' => 'movies/' . $fileName,
            'rating' => $request->rating ?? 0,
            'genre' => $request->genre,
            'release_date' => $request->release_date,
            'video_url' => $videoPath,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Movie berhasil ditambahkan',
            'data' => $movie
        ], 201);
    }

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
            'video' => 'nullable|file|mimetypes:video/mp4,video/webm,video/ogg|max:51200'
        ]);

        $data = $request->only([
            'title',
            'overview',
            'rating',
            'genre',
            'release_date',
        ]);

        // jika upload poster baru
        if ($request->hasFile('poster')) {

            // hapus poster lama
            if ($movie->poster_url && file_exists(public_path($movie->poster_url))) {
                unlink(public_path($movie->poster_url));
            }

            // simpan poster baru
            $fileName = time() . '_' . $request->file('poster')->getClientOriginalName();
            $request->file('poster')->move(
                public_path('movies'),
                $fileName
            );

            $data['poster_url'] = 'movies/' . $fileName;
        }

        if ($request->hasFile('video')) {

            if ($movie->video_url && file_exists(public_path($movie->video_url))) {
                unlink(public_path($movie->video_url));
            }

            $videoName = time() . '_' . $request->file('video')->getClientOriginalName();
            $request->file('video')->move(
                public_path('movies/videos'),
                $videoName
            );

            $data['video_url'] = 'movies/videos/' . $videoName;
        }

        $movie->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Movie berhasil diperbarui',
            'data' => $movie
        ], 200);
    }

    public function destroy($id)
    {
        $movie = Movie::find($id);

        if (!$movie) {
            return response()->json([
                'success' => false,
                'message' => 'Movie tidak ditemukan'
            ], 404);
        }

        // hapus poster
        if ($movie->poster_url && file_exists(public_path($movie->poster_url))) {
            unlink(public_path($movie->poster_url));
        }

        $movie->delete();

        return response()->json([
            'success' => true,
            'message' => 'Movie berhasil dihapus'
        ], 200);
    }

}
