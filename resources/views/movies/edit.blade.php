@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Movie</h2>

    <form action="{{ route('movies.update',$movie['id']) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('POST')

        <input type="text" name="title" value="{{ $movie['title'] }}" class="form-control mb-2">

        <textarea name="overview" class="form-control mb-2">{{ $movie['overview'] }}</textarea>

        <input type="number" step="0.1" name="rating" value="{{ $movie['rating'] }}" class="form-control mb-2">

        <input type="text" name="genre" value="{{ $movie['genre'] }}" class="form-control mb-2">

        <input type="date" name="release_date" value="{{ $movie['release_date'] }}" class="form-control mb-2">
        <input type="file" name="video" class="form-control mb-2">

        <img src="{{ asset($movie['poster_url']) }}" width="100" class="mb-2"><br>

        <input type="file" name="poster" class="form-control mb-2">

        <button class="btn btn-success">Update</button>
    </form>
</div>
@endsection
