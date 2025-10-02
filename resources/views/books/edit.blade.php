@extends('layouts.app')

@section('title', 'Edit Buku')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Formulir Edit Buku: {{ $book->title }}</h4>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('buku.update', $book->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="title" class="form-label">Judul</label>
                        <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $book->title) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="author" class="form-label">Penulis</label>
                        <input type="text" name="author" id="author" class="form-control" value="{{ old('author', $book->author) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="synopsis" class="form-label">Sinopsis</label>
                        <textarea name="synopsis" id="synopsis" class="form-control" rows="3">{{ old('synopsis', $book->synopsis) }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="stock" class="form-label">Stok</label>
                        <input type="number" name="stock" id="stock" class="form-control" value="{{ old('stock', $book->stock) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="cover_image" class="form-label">Cover Buku (Ganti jika perlu)</label>
                        <input type="file" name="cover_image" id="cover_image" class="form-control">
                    </div>
                    
                    @if($book->cover_image)
                    <div class="mb-3">
                        <label class="form-label d-block">Cover Saat Ini:</label>
                        <img src="{{ asset('storage/' . $book->cover_image) }}" alt="Cover" width="100" class="img-thumbnail">
                    </div>
                    @endif

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('buku.index') }}" class="btn btn-secondary me-md-2">Batal</a>
                        <button type="submit" class="btn btn-success">Update Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection