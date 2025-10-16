@extends('layouts.app')

@section('title', 'Riwayat Peminjaman')

@section('content')
<div class="container">
    <div class="mb-4">
        <h1 class="text-primary">
            <i class="fas fa-history me-2"></i>Riwayat Peminjaman
        </h1>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>Buku</th>
                            <th>Peminjam</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Jatuh Tempo</th>
                        <th>Tgl Kembali</th>
                        <th>Status</th>
                        @if(auth()->user()->role === 'admin')
                            <th>Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($loans as $loan)
                        <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        @if($loan->book->cover_image)
                                            <img src="{{ asset('storage/' . $loan->book->cover_image) }}" 
                                                 alt="Cover" class="rounded" 
                                                 style="width: 40px; height: 40px; object-fit: cover;">
                                        @else
                                            <div class="rounded bg-secondary text-center" 
                                                 style="width: 40px; height: 40px;">
                                                <i class="fas fa-book text-white mt-2"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <div class="fw-bold">{{ $loan->book->title }}</div>
                                            <small class="text-muted">{{ $loan->book->author }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $loan->user->name }}</td>
                                <td>{{ \Carbon\Carbon::parse($loan->borrow_date)->format('d/m/Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($loan->due_date)->format('d/m/Y') }}</td>
                                <td>{{ $loan->returned_at ? \Carbon\Carbon::parse($loan->returned_at)->format('d/m/Y') : '-' }}</td>
                                <td>
                                @if($loan->status === 'returned')
                                    <span class="badge bg-success">Dikembalikan</span>
                                @elseif($loan->status === 'borrowed')
                                    @if(\Carbon\Carbon::parse($loan->due_date)->isPast())
                                        <span class="badge bg-danger">Terlambat</span>
                                    @else
                                        <span class="badge bg-warning">Dipinjam</span>
                                    @endif
                                @elseif($loan->status === 'pending')
                                    <span class="badge bg-info">Menunggu</span>
                                @elseif($loan->status === 'rejected')
                                    <span class="badge bg-danger">Ditolak</span>
                                @endif
                            </td>
                            @if(auth()->user()->role === 'admin')
                                <td>
                                    @if($loan->status !== 'dikembalikan')
                                        <form action="{{ route('peminjaman.update', $loan->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="action" value="return">
                                            <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Apakah Anda yakin buku ini telah dikembalikan?')">
                                                <i class="fas fa-check-circle me-1"></i>Selesai
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->role === 'admin' ? '8' : '7' }}" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                        <p class="h6">Belum ada riwayat peminjaman</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-4">
        <div class="text-muted">
            Total: {{ $loans->total() }} peminjaman
        </div>
        <div>
            {{ $loans->links() }}
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .table th {
        white-space: nowrap;
    }
    .badge {
        font-weight: 500;
    }
    /* Custom Pagination Styles */
    .pagination {
        margin-bottom: 0;
    }
    .page-link {
        padding: 0.375rem 0.75rem;
        font-size: 0.875rem;
        color: #667eea;
    }
    .page-item.active .page-link {
        background-color: #667eea;
        border-color: #667eea;
    }
    .page-link:hover {
        color: #764ba2;
    }
</style>
@endpush