@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Movie List</h2>

    <a href="{{ route('movies.create') }}" class="btn btn-primary mb-3">Tambah Movie</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <tr>
            <th>Poster</th>
            <th>Judul</th>
            <th>Rating</th>
            <th>Aksi</th>
        </tr>
        @foreach($movies as $movie)
        <tr>
            <td><img src="{{ asset($movie['poster_url']) }}" width="80"></td>
            <td>{{ $movie['title'] }}</td>
            <td>{{ $movie['rating'] }}</td>
            <td>
                <a href="{{ route('movies.show',$movie['id']) }}" class="btn btn-info btn-sm">Detail</a>
                <a href="{{ route('movies.edit',$movie['id']) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('movies.destroy',$movie['id']) }}" method="POST" style="display:inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm"
                        onclick="return confirm('Yakin hapus?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</div>
@endsection
