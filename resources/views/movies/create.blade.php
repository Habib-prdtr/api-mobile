@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Tambah Movie</h2>

    <form action="{{ route('movies.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label">Judul</label>
            <input type="text" name="title" class="form-control" placeholder="Judul movie" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Overview</label>
            <textarea name="overview" class="form-control" rows="4" placeholder="Deskripsi movie" required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Rating</label>
            <input type="number" step="0.1" name="rating" class="form-control" placeholder="0 - 10">
        </div>

        <div class="mb-3">
            <label class="form-label">Genre</label>
            <input type="text" name="genre" class="form-control" placeholder="Action, Drama, dll">
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal Rilis</label>
            <input type="date" name="release_date" class="form-control">
        </div>

        <hr>

        <div class="mb-3">
            <label class="form-label">Upload Video (Trailer / Movie)</label>
            <input type="file" name="video" class="form-control">
            <small class="text-muted">Format: MP4, WebM, OGG</small>
        </div>

        <div class="mb-3">
            <label class="form-label">Upload Poster</label>
            <input type="file" name="poster" class="form-control" required>
            <small class="text-muted">Format: JPG, JPEG, PNG</small>
        </div>

        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('movies.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
