<?php

namespace App\Http\Controllers\Web;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\Controller;

class MovieWebController extends Controller
{
    private string $apiUrl;

    public function __construct()
    {
        $this->apiUrl = env('API_URL');
    }

    public function index()
    {
        $response = Http::get($this->apiUrl);
        $movies = $response->json('data') ?? [];

        return view('movies.index', compact('movies'));
    }

    public function create()
    {
        return view('movies.create');
    }

    public function store(Request $request)
    {
        $http = Http::withToken(env('API_TOKEN'))
            ->asMultipart()
            ->attach(
                'poster',
                fopen($request->file('poster')->getPathname(), 'r'),
                $request->file('poster')->getClientOriginalName()
            );

        if ($request->hasFile('video')) {
            $http->attach(
                'video',
                fopen($request->file('video')->getPathname(), 'r'),
                $request->file('video')->getClientOriginalName()
            );
        }

        $http->post($this->apiUrl, [
            'title'        => $request->title,
            'overview'     => $request->overview,
            'rating'       => $request->rating,
            'genre'        => $request->genre,
            'release_date' => $request->release_date,
        ]);

        return redirect()->route('movies.index')->with('success', 'Movie berhasil ditambahkan');
    }

    public function show($id)
    {
        $movie = Http::get("{$this->apiUrl}/{$id}")->json('data');
        return view('movies.show', compact('movie'));
    }

    public function edit($id)
    {
        $movie = Http::get("{$this->apiUrl}/{$id}")->json('data');
        return view('movies.edit', compact('movie'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->except('_token', '_method', 'poster', 'video');

        $http = Http::withToken(env('API_TOKEN'))->asMultipart();

        if ($request->hasFile('poster')) {
            $http->attach(
                'poster',
                fopen($request->file('poster')->getPathname(), 'r'),
                $request->file('poster')->getClientOriginalName()
            );
        }

        if ($request->hasFile('video')) {
            $http->attach(
                'video',
                fopen($request->file('video')->getPathname(), 'r'),
                $request->file('video')->getClientOriginalName()
            );
        }

        $http->post("{$this->apiUrl}/{$id}", array_merge(
            $request->except('_token', '_method', 'poster', 'video')
        ));

        return redirect()->route('movies.index')
            ->with('success', 'Movie berhasil diperbarui');
    }


    public function destroy($id)
    {
        Http::withToken(env('API_TOKEN'))
        ->delete("{$this->apiUrl}/{$id}");

        return redirect()->route('movies.index')
            ->with('success', 'Movie berhasil dihapus');
    }
}
