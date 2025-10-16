@extends('layouts.app')

@section('title', 'Dashboard Peminjam')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="text-primary mb-0">
            <i class="fas fa-tachometer-alt me-2"></i>Dashboard Peminjam
        </h1>
    </div>

    @if(!Auth::user()->profile?->is_complete)
        <div class="alert alert-warning mb-4">
            <i class="fas fa-exclamation-circle me-2"></i>
            Silakan lengkapi profil Anda untuk dapat menggunakan layanan perpustakaan.
            <a href="{{ route('profile.edit') }}" class="alert-link ms-2">Lengkapi Sekarang</a>
        </div>
    @endif

    <!-- Info Cards -->
    <div class="row">
        <!-- Buku Dipinjam -->
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Buku Dipinjam</h6>
                            <h3 class="mb-0">{{ $activeBorrowings }}</h3>
                        </div>
                        <div class="bg-primary bg-opacity-10 p-3 rounded">
                            <i class="fas fa-book-reader fa-2x text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Menunggu Persetujuan -->
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Menunggu Persetujuan</h6>
                            <h3 class="mb-0">{{ $pendingBorrowings }}</h3>
                        </div>
                        <div class="bg-warning bg-opacity-10 p-3 rounded">
                            <i class="fas fa-clock fa-2x text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Riwayat Peminjaman -->
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Total Peminjaman</h6>
                            <h3 class="mb-0">{{ $totalBorrowings }}</h3>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded">
                            <i class="fas fa-history fa-2x text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Peminjaman Aktif -->
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-book-reader me-2 text-primary"></i>
                        Peminjaman Aktif
                    </h5>
                </div>
                <div class="card-body">
                    @if($activeLoans->count() > 0)
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Buku</th>
                                        <th>Tanggal Pinjam</th>
                                        <th>Jatuh Tempo</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($activeLoans as $loan)
                                        <tr>
                                            <td>{{ $loan->book->title }}</td>
                                            <td>{{ $loan->borrow_date->format('d/m/Y') }}</td>
                                            <td>
                                                <span class="@if($loan->due_date->isPast()) text-danger @endif">
                                                    {{ $loan->due_date->format('d/m/Y') }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($loan->due_date->isPast())
                                                    <span class="badge bg-danger">Terlambat</span>
                                                @else
                                                    <span class="badge bg-success">Dipinjam</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted mb-0">Tidak ada peminjaman aktif.</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Rekomendasi Buku -->
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-star me-2 text-warning"></i>
                        Rekomendasi Buku
                    </h5>
                </div>
                <div class="card-body">
                    @if($recommendedBooks->count() > 0)
                        <div class="row">
                            @foreach($recommendedBooks as $book)
                                <div class="col-md-6 mb-3">
                                    <div class="d-flex align-items-center gap-2">
                                        @if($book->cover_image)
                                            <img src="{{ asset('storage/' . $book->cover_image) }}" 
                                                 alt="Cover" class="rounded" 
                                                 style="width: 50px; height: 50px; object-fit: cover;">
                                        @else
                                            <div class="rounded bg-secondary" 
                                                 style="width: 50px; height: 50px;">
                                            </div>
                                        @endif
                                        <div>
                                            <h6 class="mb-0">{{ $book->title }}</h6>
                                            <small class="text-muted">{{ $book->author }}</small>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted mb-0">Belum ada rekomendasi buku.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection