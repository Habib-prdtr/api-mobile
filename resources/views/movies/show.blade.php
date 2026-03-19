@extends('layouts.app')

@section('content')
<div class="container">
    <h2>{{ $movie['title'] }}</h2>

    <img src="{{ asset($movie['poster_url']) }}" width="200">

    <p>{{ $movie['overview'] }}</p>

    <p><strong>Rating:</strong> {{ $movie['rating'] }}</p>
    <p><strong>Genre:</strong> {{ $movie['genre'] }}</p>
    <p><strong>Release:</strong> {{ $movie['release_date'] }}</p>

    @if(!empty($movie['video_url']))
        <p>
            <strong>Trailer:</strong><br>
            <a href="{{ $movie['video_url'] }}" target="_blank" class="btn btn-primary mt-2">
                ▶ Play Trailer
            </a>
        </p>
    @endif

    <a href="{{ route('movies.index') }}" class="btn btn-secondary">Kembali</a>
</div>
@endsection
