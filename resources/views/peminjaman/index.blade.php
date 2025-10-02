@extends('layouts.app')

@section('title', 'Daftar Peminjaman')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="text-primary">
            <i class="fas fa-book-reader me-2"></i>Daftar Peminjaman
        </h1>
        <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">
            <i class="fas fa-plus-circle me-2"></i>Tambah Peminjaman
        </a>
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
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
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
                                <td>
                                    @if($loan->status === 'dikembalikan')
                                        <span class="badge bg-success">Dikembalikan</span>
                                    @else
                                        @if(\Carbon\Carbon::parse($loan->due_date)->isPast() && $loan->status === 'dipinjam')
                                            <span class="badge bg-danger">Terlambat</span>
                                        @else
                                            <span class="badge bg-warning">Dipinjam</span>
                                        @endif
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($loan->status === 'dipinjam')
                                        <form action="{{ route('peminjaman.update', $loan->id) }}" 
                                              method="POST" 
                                              class="d-inline">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" 
                                                    class="btn btn-success btn-sm"
                                                    onclick="return confirm('Tandai buku ini sebagai dikembalikan?')">
                                                <i class="fas fa-check-circle"></i> Tandai Kembali
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                        <p class="h6">Belum ada data peminjaman</p>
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
</style>
@endpush
