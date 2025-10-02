@extends('layouts.app')

@section('title', $book->title)

@section('content')
<div class="container">
    <a href="{{ route('dashboard') }}" class="btn btn-secondary mb-3">← Kembali ke Dashboard</a>

    <div class="card mb-3 shadow">
        <div class="row g-0">
            <div class="col-md-4">
                @if($book->cover_image)
                    <img src="{{ asset('storage/' . $book->cover_image) }}" class="img-fluid rounded-start" alt="Cover {{ $book->title }}">
                @else
                    <img src="https://via.placeholder.com/300x400.png?text=No+Cover" class="img-fluid rounded-start" alt="No Cover">
                @endif
            </div>
            <div class="col-md-8">
                <div class="card-body">
                    <h2 class="card-title">{{ $book->title }}</h2>
                    <h5 class="text-muted mb-3">Pengarang: {{ $book->author }}</h5>
                    <p><strong>Stok:</strong> {{ $book->stock }}</p>
                    <hr>
                    <h5>Sinopsis:</h5>
                    <p style="white-space: pre-line;">{{ $book->synopsis ?? 'Sinopsis belum tersedia.' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
