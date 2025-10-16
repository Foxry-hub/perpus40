@extends('layouts.app')

@section('title', 'Katalog Buku')

@section('content')
<div class="container">
    <div class="mb-4">
        <h1 class="text-primary"><i class="fas fa-book me-2"></i>Katalog Buku Perpustakaan</h1>
    </div>

    <div class="row mb-4">
        <div class="col-md-8">
            <form action="{{ route('buku.index') }}" method="GET" class="d-flex gap-2">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" 
                           placeholder="Cari judul atau penulis..." 
                           value="{{ request('search') }}">
                    <select name="category" class="form-select" style="max-width: 200px;">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    <button class="btn btn-outline-primary" type="submit">
                        <i class="fas fa-search me-1"></i>Cari
                    </button>
                </div>
            </form>
        </div>
        @if(request('search') || request('category'))
            <div class="col-md-4 text-end">
                <a href="{{ route('buku.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-times me-1"></i>Reset Filter
                </a>
            </div>
        @endif
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
        @forelse ($books as $book)
            <div class="col">
                <div class="card h-100 shadow-sm">
                    <div class="position-relative">
                        @if($book->cover_image)
                            <img src="{{ asset('storage/' . $book->cover_image) }}" 
                                 class="card-img-top" 
                                 alt="Cover {{ $book->title }}"
                                 style="height: 200px; object-fit: cover;">
                        @else
                            <div class="text-center bg-light py-4">
                                <i class="fas fa-book fa-4x text-secondary"></i>
                            </div>
                        @endif
                        <div class="position-absolute top-0 end-0 p-2">
                            @if($book->stock > 0)
                                <span class="badge bg-success">Tersedia</span>
                            @else
                                <span class="badge bg-danger">Dipinjam</span>
                            @endif
                        </div>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title text-truncate">{{ $book->title }}</h5>
                        <p class="card-text text-muted mb-1">{{ $book->author }}</p>
                        <p class="mb-1">
                            <span class="badge bg-info">
                                <i class="fas fa-folder-open me-1"></i>{{ $book->category->name ?? 'Tanpa Kategori' }}
                            </span>
                        </p>
                        <small class="text-muted">ISBN: {{ $book->isbn ?? 'N/A' }}</small>
                    </div>
                    <div class="card-footer bg-transparent d-flex flex-column gap-2">
                        <a href="{{ route('buku.show', $book->id) }}" 
                           class="btn btn-outline-primary btn-sm w-100">
                            <i class="fas fa-info-circle me-1"></i>Detail Buku
                        </a>
                        
                        @auth
                            @if($book->stock > 0 && auth()->user()->role === 'peminjam')
                                <form action="{{ route('buku.pinjam', $book->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" 
                                            class="btn btn-success btn-sm w-100"
                                            onclick="return confirm('Apakah Anda yakin ingin meminjam buku ini?')">
                                        <i class="fas fa-book-reader me-1"></i>Pinjam Buku
                                    </button>
                                </form>
                            @elseif($book->stock <= 0)
                                <button class="btn btn-danger btn-sm w-100" disabled>
                                    <i class="fas fa-times-circle me-1"></i>Stok Habis
                                </button>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <div class="text-muted">
                    <i class="fas fa-inbox fa-3x mb-3"></i>
                    <p class="h6">Data buku tidak ditemukan</p>
                </div>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-between align-items-center mt-4">
        @if($books instanceof \Illuminate\Pagination\LengthAwarePaginator)
            <div class="text-muted">
                Menampilkan {{ $books->count() ? $books->firstItem() : 0 }} 
                sampai {{ $books->count() ? $books->lastItem() : 0 }} 
                dari {{ $books->total() }} buku
            </div>
            <div>
                {{ $books->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
<style>
    .card {
        transition: transform 0.2s;
    }
    .card:hover {
        transform: translateY(-5px);
    }
    .card-img-top {
        border-top-left-radius: calc(0.375rem - 1px);
        border-top-right-radius: calc(0.375rem - 1px);
    }
</style>
@endpush