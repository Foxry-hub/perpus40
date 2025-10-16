@extends('layouts.app')

@section('title', 'Laporan Peminjaman Buku')

@section('content')
<div class="container py-4">
    <div class="mb-4">
        <h1 class="text-primary">
            <i class="fas fa-file-alt me-2"></i>Laporan Peminjaman Buku
        </h1>
        <p class="text-muted">Generate dan cetak laporan peminjaman buku perpustakaan</p>
    </div>

    <!-- Filter Section -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="card-title mb-0">
                <i class="fas fa-filter me-2 text-primary"></i>Filter Laporan
            </h5>
        </div>
        <div class="card-body">
            <form action="{{ route('laporan.index') }}" method="GET" id="filterForm">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu</option>
                            <option value="borrowed" {{ request('status') == 'borrowed' ? 'selected' : '' }}>Dipinjam</option>
                            <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>Dikembalikan</option>
                            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="start_date" class="form-label">Tanggal Mulai</label>
                        <input type="date" name="start_date" id="start_date" class="form-control" value="{{ request('start_date') }}">
                    </div>
                    <div class="col-md-3">
                        <label for="end_date" class="form-label">Tanggal Akhir</label>
                        <input type="date" name="end_date" id="end_date" class="form-control" value="{{ request('end_date') }}">
                    </div>
                    <div class="col-md-3">
                        <label for="user_id" class="form-label">Peminjam</label>
                        <select name="user_id" id="user_id" class="form-select">
                            <option value="">Semua Peminjam</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="mt-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search me-1"></i>Tampilkan
                    </button>
                    <a href="{{ route('laporan.index') }}" class="btn btn-secondary">
                        <i class="fas fa-redo me-1"></i>Reset
                    </a>
                    <button type="button" class="btn btn-success ms-auto" onclick="generatePDF()">
                        <i class="fas fa-file-pdf me-1"></i>Download PDF
                    </button>
                    <button type="button" class="btn btn-success" onclick="generateExcel()">
                        <i class="fas fa-file-excel me-1"></i>Download Excel
                    </button>
                    <button type="button" class="btn btn-info" onclick="previewReport()">
                        <i class="fas fa-eye me-1"></i>Preview
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Statistik -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Total Peminjaman</h6>
                            <h3 class="mb-0">{{ $loans->total() }}</h3>
                        </div>
                        <div class="bg-primary bg-opacity-10 p-3 rounded">
                            <i class="fas fa-book fa-2x text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Dikembalikan</h6>
                            <h3 class="mb-0">{{ $loans->where('status', 'returned')->count() }}</h3>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded">
                            <i class="fas fa-check-circle fa-2x text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Dipinjam</h6>
                            <h3 class="mb-0">{{ $loans->where('status', 'borrowed')->count() }}</h3>
                        </div>
                        <div class="bg-warning bg-opacity-10 p-3 rounded">
                            <i class="fas fa-book-reader fa-2x text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Menunggu</h6>
                            <h3 class="mb-0">{{ $loans->where('status', 'pending')->count() }}</h3>
                        </div>
                        <div class="bg-info bg-opacity-10 p-3 rounded">
                            <i class="fas fa-clock fa-2x text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Data -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="card-title mb-0">Data Peminjaman</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Peminjam</th>
                            <th>Buku</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Jatuh Tempo</th>
                            <th>Tgl Kembali</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($loans as $index => $loan)
                            <tr>
                                <td>{{ $loans->firstItem() + $index }}</td>
                                <td>{{ $loan->user->name }}</td>
                                <td>
                                    <div class="fw-bold">{{ $loan->book->title }}</div>
                                    <small class="text-muted">{{ $loan->book->author }}</small>
                                </td>
                                <td>{{ $loan->borrow_date ? \Carbon\Carbon::parse($loan->borrow_date)->format('d/m/Y') : '-' }}</td>
                                <td>{{ $loan->due_date ? \Carbon\Carbon::parse($loan->due_date)->format('d/m/Y') : '-' }}</td>
                                <td>{{ $loan->returned_at ? \Carbon\Carbon::parse($loan->returned_at)->format('d/m/Y') : '-' }}</td>
                                <td>
                                    @if($loan->status === 'returned')
                                        <span class="badge bg-success">Dikembalikan</span>
                                    @elseif($loan->status === 'borrowed')
                                        <span class="badge bg-warning">Dipinjam</span>
                                    @elseif($loan->status === 'pending')
                                        <span class="badge bg-info">Menunggu</span>
                                    @elseif($loan->status === 'rejected')
                                        <span class="badge bg-danger">Ditolak</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                        <p class="h6">Tidak ada data peminjaman</p>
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

@push('scripts')
<script>
function generatePDF() {
    const form = document.getElementById('filterForm');
    const params = new URLSearchParams(new FormData(form));
    window.location.href = "{{ route('laporan.pdf') }}?" + params.toString();
}

function generateExcel() {
    const form = document.getElementById('filterForm');
    const params = new URLSearchParams(new FormData(form));
    window.location.href = "{{ route('laporan.excel') }}?" + params.toString();
}

function previewReport() {
    const form = document.getElementById('filterForm');
    const params = new URLSearchParams(new FormData(form));
    window.open("{{ route('laporan.preview') }}?" + params.toString(), '_blank');
}
</script>
@endpush
@endsection
