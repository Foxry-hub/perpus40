@extends('layouts.app')

@section('title', 'Riwayat Peminjaman Saya')

@section('content')
<div class="container py-4">
    <div class="mb-4">
        <h1 class="text-primary">
            <i class="fas fa-history me-2"></i>Riwayat Peminjaman Saya
        </h1>
        <p class="text-muted">Lihat semua riwayat peminjaman buku Anda</p>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                    <tr>
                            <th style="border: none;">No</th>
                            <th style="border: none;">Buku</th>
                            <th style="border: none;">Tgl Pinjam</th>
                            <th style="border: none;">Tgl Jatuh Tempo</th>
                            <th style="border: none;">Tgl Kembali</th>
                            <th style="border: none;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($loans as $loan)
                            <tr>
                                <td>{{ ($loans->currentPage() - 1) * $loans->perPage() + $loop->iteration }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        @if($loan->book->cover_image)
                                            <img src="{{ asset('storage/' . $loan->book->cover_image) }}" 
                                                 alt="Cover" class="rounded" 
                                                 style="width: 50px; height: 50px; object-fit: cover; border: 2px solid #f0f0f0;">
                                        @else
                                            <div class="rounded bg-secondary text-center" 
                                                 style="width: 50px; height: 50px;">
                                                <i class="fas fa-book text-white" style="line-height: 50px;"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <div class="fw-bold text-dark">{{ $loan->book->title }}</div>
                                            <small class="text-muted">
                                                <i class="fas fa-user me-1"></i>{{ $loan->book->author }}
                                            </small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <i class="fas fa-calendar-alt text-primary me-1"></i>
                                    {{ \Carbon\Carbon::parse($loan->borrow_date)->format('d M Y') }}
                                </td>
                                <td>
                                    <i class="fas fa-calendar-check text-warning me-1"></i>
                                    {{ \Carbon\Carbon::parse($loan->due_date)->format('d M Y') }}
                                </td>
                                <td>
                                    @if($loan->returned_at)
                                        <i class="fas fa-calendar-check text-success me-1"></i>
                                        {{ \Carbon\Carbon::parse($loan->returned_at)->format('d M Y') }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($loan->status === 'returned')
                                        <span class="badge bg-success">
                                            <i class="fas fa-check-circle me-1"></i>Dikembalikan
                                        </span>
                                    @elseif($loan->status === 'borrowed')
                                        @if(\Carbon\Carbon::parse($loan->due_date)->isPast())
                                            <span class="badge bg-danger">
                                                <i class="fas fa-exclamation-triangle me-1"></i>Terlambat
                                            </span>
                                        @else
                                            <span class="badge bg-warning">
                                                <i class="fas fa-book-reader me-1"></i>Dipinjam
                                            </span>
                                        @endif
                                    @elseif($loan->status === 'pending')
                                        <span class="badge bg-info">
                                            <i class="fas fa-clock me-1"></i>Menunggu
                                        </span>
                                    @elseif($loan->status === 'rejected')
                                        <span class="badge bg-danger">
                                            <i class="fas fa-times-circle me-1"></i>Ditolak
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fas fa-inbox fa-4x mb-3 d-block" style="opacity: 0.3;"></i>
                                        <h5 class="mb-2">Belum Ada Riwayat Peminjaman</h5>
                                        <p>Anda belum pernah meminjam buku. <a href="{{ route('buku.index') }}" class="text-primary">Mulai pinjam buku sekarang!</a></p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
        </div>
    </div>

    @if($loans->hasPages())
        <div class="d-flex justify-content-between align-items-center mt-4">
            <div class="text-muted">
                <i class="fas fa-info-circle me-1"></i>
                Menampilkan {{ $loans->firstItem() }} - {{ $loans->lastItem() }} dari {{ $loans->total() }} peminjaman
            </div>
            <div>
                {{ $loans->links() }}
            </div>
        </div>
    @endif

    <!-- Info Cards -->
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="fas fa-book-reader fa-2x text-warning mb-2"></i>
                    <h3 class="mb-0">{{ $loans->where('status', 'borrowed')->count() }}</h3>
                    <small class="text-muted">Sedang Dipinjam</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="fas fa-clock fa-2x text-info mb-2"></i>
                    <h3 class="mb-0">{{ $loans->where('status', 'pending')->count() }}</h3>
                    <small class="text-muted">Menunggu Persetujuan</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                    <h3 class="mb-0">{{ $loans->where('status', 'returned')->count() }}</h3>
                    <small class="text-muted">Sudah Dikembalikan</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="fas fa-book fa-2x text-primary mb-2"></i>
                    <h3 class="mb-0">{{ $loans->total() }}</h3>
                    <small class="text-muted">Total Peminjaman</small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .table th {
        white-space: nowrap;
        font-weight: 600;
    }
    
    .table tbody tr {
        transition: all 0.3s ease;
    }
    
    .table tbody tr:hover {
        background-color: #f8f9fa;
        transform: scale(1.01);
    }
    
    .badge {
        font-weight: 500;
        padding: 0.5rem 0.75rem;
    }
    
    .page-link {
        padding: 0.375rem 0.75rem;
        font-size: 0.875rem;
        color: #667eea;
        border-radius: 0.25rem;
        margin: 0 2px;
    }
    
    .page-item.active .page-link {
        background-color: #667eea;
        border-color: #667eea;
    }
    
    .page-link:hover {
        color: #764ba2;
        background-color: #f0f0f0;
    }
    
    .card {
        transition: all 0.3s ease;
    }
    
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 16px rgba(0,0,0,0.1) !important;
    }
</style>
@endpush
