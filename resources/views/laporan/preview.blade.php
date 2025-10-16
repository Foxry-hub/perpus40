<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview Laporan Peminjaman Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @media print {
            .no-print {
                display: none !important;
            }
            .container {
                max-width: 100% !important;
            }
        }
        body {
            background-color: #f8f9fa;
        }
        .preview-container {
            background-color: white;
            padding: 40px;
            margin: 20px auto;
            max-width: 1000px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .header-section {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 3px solid #333;
        }
        .info-section {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .signature-section {
            margin-top: 50px;
            display: flex;
            justify-content: flex-end;
        }
        .signature-box {
            text-align: center;
            width: 200px;
        }
        .signature-line {
            margin-top: 60px;
            border-top: 1px solid #333;
            padding-top: 5px;
        }
    </style>
</head>
<body>
    <!-- Action Buttons -->
    <div class="container mt-3 no-print">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <a href="{{ route('laporan.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i>Kembali
            </a>
            <div>
                <button onclick="window.print()" class="btn btn-primary">
                    <i class="fas fa-print me-1"></i>Print
                </button>
                <a href="{{ route('laporan.pdf') }}?{{ http_build_query(request()->all()) }}" class="btn btn-success">
                    <i class="fas fa-file-pdf me-1"></i>Download PDF
                </a>
            </div>
        </div>
    </div>

    <!-- Preview Content -->
    <div class="preview-container">
        <!-- Header -->
        <div class="header-section">
            <h1>PERPUSTAKAAN SMK 40</h1>
            <h3 class="text-muted">Laporan Peminjaman Buku</h3>
        </div>

        <!-- Info Laporan -->
        <div class="info-section">
            <h5>Informasi Laporan</h5>
            <table class="table table-borderless table-sm">
                <tr>
                    <td width="150"><strong>Tanggal Cetak:</strong></td>
                    <td>{{ date('d F Y, H:i') }} WIB</td>
                </tr>
                @if(request('start_date') || request('end_date'))
                    <tr>
                        <td><strong>Periode:</strong></td>
                        <td>
                            {{ request('start_date') ? \Carbon\Carbon::parse(request('start_date'))->format('d/m/Y') : '-' }}
                            s/d 
                            {{ request('end_date') ? \Carbon\Carbon::parse(request('end_date'))->format('d/m/Y') : '-' }}
                        </td>
                    </tr>
                @endif
                @if(request('status'))
                    <tr>
                        <td><strong>Status:</strong></td>
                        <td>{{ ucfirst(request('status')) }}</td>
                    </tr>
                @endif
                @if($filters['user_name'])
                    <tr>
                        <td><strong>Peminjam:</strong></td>
                        <td>{{ $filters['user_name'] }}</td>
                    </tr>
                @endif
            </table>
        </div>

        <!-- Statistik -->
        <div class="row mb-4">
            <div class="col">
                <div class="card text-center">
                    <div class="card-body">
                        <h6 class="text-muted">Total</h6>
                        <h3>{{ $stats['total'] }}</h3>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card text-center">
                    <div class="card-body">
                        <h6 class="text-muted">Dikembalikan</h6>
                        <h3 class="text-success">{{ $stats['returned'] }}</h3>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card text-center">
                    <div class="card-body">
                        <h6 class="text-muted">Dipinjam</h6>
                        <h3 class="text-warning">{{ $stats['borrowed'] }}</h3>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card text-center">
                    <div class="card-body">
                        <h6 class="text-muted">Menunggu</h6>
                        <h3 class="text-info">{{ $stats['pending'] }}</h3>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card text-center">
                    <div class="card-body">
                        <h6 class="text-muted">Ditolak</h6>
                        <h3 class="text-danger">{{ $stats['rejected'] }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Data -->
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th width="5%">No</th>
                        <th width="15%">Peminjam</th>
                        <th width="25%">Buku</th>
                        <th width="12%">Tgl Pinjam</th>
                        <th width="12%">Jatuh Tempo</th>
                        <th width="12%">Tgl Kembali</th>
                        <th width="12%">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($loans as $index => $loan)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $loan->user->name }}</td>
                            <td>
                                <strong>{{ $loan->book->title }}</strong><br>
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
                                <div class="text-muted">Tidak ada data peminjaman</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Signature -->
        <div class="signature-section">
            <div class="signature-box">
                <p>{{ date('d F Y') }}</p>
                <p class="mb-2">{{ auth()->user()->role === 'admin' ? 'Administrator' : 'Petugas Perpustakaan' }}</p>
                <div class="signature-line">
                    <strong>{{ auth()->user()->name }}</strong>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="mt-4 pt-3 border-top text-end">
            <small class="text-muted">
                Dokumen ini dicetak secara otomatis oleh Sistem Perpustakaan SMK 40<br>
                Dicetak oleh: {{ auth()->user()->name }} pada {{ date('d F Y, H:i') }} WIB
            </small>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
