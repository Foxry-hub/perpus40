@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container">
    <div class="mb-4">
        <h1 class="display-6 mb-3">
            <i class="fas fa-home text-primary me-2"></i>
            Dashboard
        </h1>
        <p class="lead" style="color: #666;">
            Selamat datang kembali, <span class="fw-bold" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">{{ Auth::user()->name }}</span>
        </p>
    </div>

    {{-- Alert Messages --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Main Content --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            {{-- Search Bar --}}
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="card-title mb-0">
                    <i class="fas fa-book text-primary me-2"></i>
                    Katalog Buku
                </h3>
                <div class="col-md-6">
                    <form action="{{ route('dashboard') }}" method="GET" class="search-form">
                        <div class="input-group">
                            <input type="text" 
                                   name="search" 
                                   class="form-control" 
                                   placeholder="Cari judul atau penulis..." 
                                   value="{{ request('search') }}"
                                   aria-label="Search books">
                            <button class="btn btn-outline-primary" type="submit">
                                <i class="fas fa-search me-1"></i>Cari
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Books Grid --}}
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
                @forelse ($books as $book)
                    <div class="col">
                        <div class="card h-100 shadow-sm hover-card">
                            {{-- Book Cover --}}
                            <div class="position-relative">
                                <img src="{{ $book->cover_image ? asset('storage/' . $book->cover_image) : 'https://via.placeholder.com/180x250.png?text=No+Cover' }}" 
                                     class="card-img-top" 
                                     alt="{{ $book->cover_image ? 'Cover ' . $book->title : 'No Cover' }}"
                                     style="height: 250px; object-fit: cover;">
                                
                                {{-- Availability Badge --}}
                                <div class="position-absolute top-0 end-0 p-2">
                                    <span class="badge {{ $book->stock > 0 ? 'bg-success' : 'bg-danger' }}">
                                        {{ $book->stock > 0 ? 'Tersedia' : 'Stok Habis' }}
                                    </span>
                                </div>
                            </div>

                            {{-- Book Details --}}
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title mb-1">
                                    <a href="{{ route('buku.show', $book->id) }}" 
                                       class="text-decoration-none text-dark book-title">
                                        {{ Str::limit($book->title, 50) }}
                                    </a>
                                </h5>
                                <p class="card-text text-muted mb-2">
                                    <i class="fas fa-user-edit me-1"></i>
                                    {{ Str::limit($book->author, 30) }}
                                </p>
                                <small class="text-muted mb-3">ISBN: {{ $book->isbn ?? 'N/A' }}</small>
                            
                                {{-- Action Buttons --}}
                                <div class="d-grid gap-2 mt-auto">
                                    <a href="{{ route('buku.show', $book->id) }}" 
                                       class="btn btn-outline-primary"
                                       title="Lihat detail buku">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Lihat Detail
                                    </a>
                            
                                    @if($book->stock > 0)
                                        <form action="{{ route('buku.pinjam', $book->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" 
                                                    class="btn btn-primary w-100 gradient-button"
                                                    title="Pinjam buku ini">
                                                <i class="fas fa-book-reader me-1"></i>
                                                Pinjam
                                            </button>
                                        </form>
                                    @else
                                        <button class="btn btn-secondary w-100" 
                                                disabled
                                                title="Buku tidak tersedia">
                                            <i class="fas fa-times-circle me-1"></i>
                                            Stok Habis
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info text-center">
                            <i class="fas fa-info-circle me-2"></i>
                            Belum ada buku yang ditambahkan.
                        </div>
                    </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            <div class="d-flex justify-content-between align-items-center mt-4">
                @if($books instanceof \Illuminate\Pagination\LengthAwarePaginator)
                    <div class="text-muted">
                        Menampilkan {{ $books->count() ? $books->firstItem() : 0 }} 
                        sampai {{ $books->count() ? $books->lastItem() : 0 }} 
                        dari {{ $books->total() }} buku
                    </div>
                    <div class="pagination-container">
                        {{ $books->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .hover-card {
        transition: all 0.3s ease;
        border: 1px solid rgba(0,0,0,.125);
    }
    .hover-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.5rem 1rem rgba(0,0,0,.15) !important;
    }
    .gradient-button {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        transition: all 0.3s ease;
    }
    .gradient-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102,126,234,0.4);
    }
    .card-img-top {
        border-top-left-radius: calc(0.375rem - 1px);
        border-top-right-radius: calc(0.375rem - 1px);
    }
    .book-title {
        color: #2d3748;
        transition: color 0.3s ease;
    }
    .book-title:hover {
        color: #4a5568;
    }
    .search-form .form-control:focus {
        box-shadow: 0 0 0 0.2rem rgba(102,126,234,0.25);
        border-color: #667eea;
    }
    .pagination-container .pagination {
        margin-bottom: 0;
    }
</style>
@endpush
@endsection