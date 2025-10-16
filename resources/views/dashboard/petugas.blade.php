@extends('layouts.app')

@section('title', 'Dashboard Petugas')

@section('content')
<div class="container">
    <h1 class="mb-4 text-primary">
        <i class="fas fa-tachometer-alt me-2"></i>Dashboard Petugas
    </h1>

    <div class="row">
        <!-- Kartu Permintaan Peminjaman -->
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Permintaan Peminjaman</h6>
                            <h3 class="mb-0">{{ $pendingLoans }}</h3>
                        </div>
                        <div class="bg-warning bg-opacity-10 p-3 rounded">
                            <i class="fas fa-clock fa-2x text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kartu Peminjaman Aktif -->
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Peminjaman Aktif</h6>
                            <h3 class="mb-0">{{ $activeLoans }}</h3>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded">
                            <i class="fas fa-book-reader fa-2x text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kartu Peminjaman Terlambat -->
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Terlambat</h6>
                            <h3 class="mb-0">{{ $overdueLoans }}</h3>
                        </div>
                        <div class="bg-danger bg-opacity-10 p-3 rounded">
                            <i class="fas fa-exclamation-circle fa-2x text-danger"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Permintaan Peminjaman Terbaru -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-clipboard-list me-2 text-primary"></i>
                    Permintaan Peminjaman Terbaru
                </h5>
                <a href="{{ route('peminjaman.pending') }}" class="btn btn-primary btn-sm">
                    Lihat Semua
                </a>
            </div>
        </div>
        <div class="card-body">
            @if($recentPendingLoans->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Peminjam</th>
                                <th>Buku</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentPendingLoans as $loan)
                                <tr>
                                    <td>{{ $loan->user->name }}</td>
                                    <td>{{ $loan->book->title }}</td>
                                    <td>{{ $loan->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <span class="badge bg-warning">Menunggu</span>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <form action="{{ route('peminjaman.update', $loan->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="action" value="approve">
                                                <button type="submit" class="btn btn-success btn-sm" 
                                                        onclick="return confirm('Setujui peminjaman ini?')">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                            <form action="{{ route('peminjaman.update', $loan->id) }}" method="POST" class="d-inline ms-1">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="action" value="reject">
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                        onclick="return confirm('Tolak peminjaman ini?')">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted mb-0 text-center py-4">
                    <i class="fas fa-inbox fa-3x d-block mb-3"></i>
                    Tidak ada permintaan peminjaman baru.
                </p>
            @endif
        </div>
    </div>
</div>
@endsection