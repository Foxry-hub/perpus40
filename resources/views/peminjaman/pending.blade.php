@extends('layouts.app')

@section('title', 'Permintaan Peminjaman')

@section('content')
<div class="container">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">
                <i class="fas fa-clipboard-list me-2"></i>Daftar Permintaan Peminjaman
            </h5>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Peminjam</th>
                            <th>Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($loans as $index => $loan)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $loan->user->name }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        @if($loan->book->cover_image)
                                            <img src="{{ asset('storage/' . $loan->book->cover_image) }}" 
                                                 alt="Cover" style="width: 40px; height: 40px; object-fit: cover;">
                                        @endif
                                        <div>
                                            <div class="fw-bold">{{ $loan->book->title }}</div>
                                            <small class="text-muted">{{ $loan->book->author }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $loan->borrow_date ? $loan->borrow_date->format('d/m/Y') : '-' }}</td>
                                <td>
                                    @if($loan->status == 'pending')
                                        <span class="badge bg-warning">Menunggu Persetujuan</span>
                                    @elseif($loan->status == 'borrowed')
                                        <span class="badge bg-success">Dipinjam</span>
                                    @elseif($loan->status == 'rejected')
                                        <span class="badge bg-danger">Ditolak</span>
                                    @elseif($loan->status == 'returned')
                                        <span class="badge bg-info">Dikembalikan</span>
                                    @endif
                                </td>
                                <td>
                                    @if($loan->status == 'pending')
                                        <div class="btn-group">
                                            <form action="{{ route('peminjaman.update', $loan->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="action" value="approve">
                                                <button type="submit" class="btn btn-success btn-sm" 
                                                        onclick="return confirm('Setujui peminjaman ini?')">
                                                    <i class="fas fa-check me-1"></i>Setujui
                                                </button>
                                            </form>
                                            <form action="{{ route('peminjaman.update', $loan->id) }}" method="POST" class="d-inline ms-1">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="action" value="reject">
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                        onclick="return confirm('Tolak peminjaman ini?')">
                                                    <i class="fas fa-times me-1"></i>Tolak
                                                </button>
                                            </form>
                                        </div>
                                    @elseif($loan->status == 'borrowed')
                                        <form action="{{ route('peminjaman.update', $loan->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="action" value="return">
                                            <button type="submit" class="btn btn-primary btn-sm"
                                                    onclick="return confirm('Tandai buku ini sudah dikembalikan?')">
                                                <i class="fas fa-undo me-1"></i>Kembalikan
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="fas fa-inbox fa-3x mb-3"></i>
                                        <p>Belum ada permintaan peminjaman</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($loans->hasPages())
                <div class="d-flex justify-content-end mt-3">
                    {{ $loans->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection