<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Peminjaman Buku</title>
    <style>
        @page {
            margin: 2cm 1.5cm;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 10pt;
            line-height: 1.4;
            color: #1a1a1a;
        }
        
        .header {
            text-align: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 4px solid #2563eb;
        }
        
        .header .logo-section {
            margin-bottom: 10px;
        }
        
        .header h1 {
            font-size: 18pt;
            margin-bottom: 3px;
            color: #2563eb;
            font-weight: 800;
            letter-spacing: 0.5px;
        }
        
        .header .school-info {
            font-size: 9pt;
            color: #666;
            margin-bottom: 8px;
        }
        
        .header h2 {
            font-size: 14pt;
            font-weight: 700;
            color: #1e3a8a;
            margin-top: 10px;
        }
        
        .info-box {
            background: #f8f9fa;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            padding: 12px 15px;
            margin-bottom: 18px;
        }
        
        .info-box h3 {
            font-size: 11pt;
            margin-bottom: 8px;
            color: #1e3a8a;
            font-weight: 700;
        }
        
        .info-row {
            margin-bottom: 4px;
            font-size: 9pt;
        }
        
        .info-label {
            display: inline-block;
            width: 140px;
            font-weight: 600;
            color: #374151;
        }
        
        .info-value {
            color: #1a1a1a;
        }
        
        .stats-container {
            margin-bottom: 20px;
            page-break-inside: avoid;
        }
        
        .stats-grid {
            display: table;
            width: 100%;
            border-collapse: collapse;
        }
        
        .stat-card {
            display: table-cell;
            background: #dbeafe;
            border: 1px solid #2563eb;
            padding: 10px;
            text-align: center;
            width: 20%;
        }
        
        .stat-card h4 {
            font-size: 8pt;
            color: #1e3a8a;
            margin-bottom: 5px;
            font-weight: 600;
        }
        
        .stat-card .number {
            font-size: 20pt;
            font-weight: 800;
            color: #2563eb;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            page-break-inside: auto;
        }
        
        table thead {
            background: linear-gradient(135deg, #2563eb 0%, #1e3a8a 100%);
            background: #2563eb;
            color: white;
        }
        
        table thead tr {
            page-break-inside: avoid;
            page-break-after: avoid;
        }
        
        table th {
            padding: 10px 8px;
            text-align: left;
            font-size: 9pt;
            font-weight: 700;
            border: 1px solid #1d4ed8;
        }
        
        table td {
            padding: 8px;
            font-size: 8.5pt;
            border: 1px solid #e5e7eb;
            vertical-align: top;
        }
        
        table tbody tr {
            page-break-inside: avoid;
        }
        
        table tbody tr:nth-child(even) {
            background-color: #f9fafb;
        }
        
        table tbody tr:nth-child(odd) {
            background-color: white;
        }
        
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 7.5pt;
            font-weight: 700;
            color: white;
            text-align: center;
        }
        
        .badge-success { background-color: #10b981; }
        .badge-warning { background-color: #f59e0b; }
        .badge-info { background-color: #3b82f6; }
        .badge-danger { background-color: #ef4444; }
        .badge-secondary { background-color: #6b7280; }
        
        .book-title {
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 2px;
        }
        
        .book-author {
            font-size: 7.5pt;
            color: #6b7280;
        }
        
        .signature-section {
            margin-top: 35px;
            page-break-inside: avoid;
        }
        
        .signature-box {
            float: right;
            text-align: center;
            width: 200px;
        }
        
        .signature-box p {
            font-size: 9pt;
            margin-bottom: 4px;
        }
        
        .signature-line {
            margin-top: 65px;
            border-top: 1.5px solid #1a1a1a;
            padding-top: 6px;
            font-weight: 700;
            font-size: 9pt;
        }
        
        .footer {
            margin-top: 50px;
            padding-top: 12px;
            border-top: 2px solid #e5e7eb;
            clear: both;
            page-break-inside: avoid;
        }
        
        .footer p {
            font-size: 8pt;
            color: #6b7280;
            text-align: center;
            margin-bottom: 3px;
        }
        
        .empty-state {
            text-align: center;
            padding: 30px 20px;
            color: #9ca3af;
            font-style: italic;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="logo-section">
            <h1>PERPUSTAKAAN SMK 40</h1>
            <div class="school-info">Jl. Pendidikan No. 40, Jakarta | Telp: (021) 1234-5678</div>
        </div>
        <h2>LAPORAN PEMINJAMAN BUKU</h2>
    </div>

    <!-- Info Laporan -->
    <div class="info-box">
        <h3>Informasi Laporan</h3>
        <div class="info-row">
            <span class="info-label">Tanggal Cetak:</span>
            <span class="info-value">{{ date('d F Y, H:i') }} WIB</span>
        </div>
        @if($filters['start_date'] || $filters['end_date'])
            <div class="info-row">
                <span class="info-label">Periode:</span>
                <span class="info-value">
                    {{ $filters['start_date'] ? \Carbon\Carbon::parse($filters['start_date'])->format('d/m/Y') : '-' }}
                    s/d 
                    {{ $filters['end_date'] ? \Carbon\Carbon::parse($filters['end_date'])->format('d/m/Y') : '-' }}
                </span>
            </div>
        @endif
        @if($filters['status'])
            <div class="info-row">
                <span class="info-label">Status:</span>
                <span class="info-value">{{ ucfirst($filters['status']) }}</span>
            </div>
        @endif
        @if($filters['user_name'])
            <div class="info-row">
                <span class="info-label">Peminjam:</span>
                <span class="info-value">{{ $filters['user_name'] }}</span>
            </div>
        @endif
    </div>

    <!-- Statistik -->
    <div class="stats-container">
        <div class="stats-grid">
            <div class="stat-card">
                <h4>Total</h4>
                <div class="number">{{ $stats['total'] }}</div>
            </div>
            <div class="stat-card">
                <h4>Dikembalikan</h4>
                <div class="number">{{ $stats['returned'] }}</div>
            </div>
            <div class="stat-card">
                <h4>Dipinjam</h4>
                <div class="number">{{ $stats['borrowed'] }}</div>
            </div>
            <div class="stat-card">
                <h4>Menunggu</h4>
                <div class="number">{{ $stats['pending'] }}</div>
            </div>
            <div class="stat-card">
                <h4>Ditolak</h4>
                <div class="number">{{ $stats['rejected'] }}</div>
            </div>
        </div>
    </div>

    <!-- Tabel Data -->
    <table>
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 16%;">Peminjam</th>
                <th style="width: 26%;">Buku</th>
                <th style="width: 11%;">Tgl Pinjam</th>
                <th style="width: 11%;">Jatuh Tempo</th>
                <th style="width: 11%;">Tgl Kembali</th>
                <th style="width: 13%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($loans as $index => $loan)
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td>{{ $loan->user->name }}</td>
                    <td>
                        <div class="book-title">{{ $loan->book->title }}</div>
                        <div class="book-author">{{ $loan->book->author }}</div>
                    </td>
                    <td style="text-align: center;">
                        {{ $loan->borrow_date ? \Carbon\Carbon::parse($loan->borrow_date)->format('d/m/Y') : '-' }}
                    </td>
                    <td style="text-align: center;">
                        {{ $loan->due_date ? \Carbon\Carbon::parse($loan->due_date)->format('d/m/Y') : '-' }}
                    </td>
                    <td style="text-align: center;">
                        {{ $loan->returned_at ? \Carbon\Carbon::parse($loan->returned_at)->format('d/m/Y') : '-' }}
                    </td>
                    <td style="text-align: center;">
                        @if($loan->status === 'returned')
                            <span class="badge badge-success">Dikembalikan</span>
                        @elseif($loan->status === 'borrowed')
                            <span class="badge badge-warning">Dipinjam</span>
                        @elseif($loan->status === 'pending')
                            <span class="badge badge-info">Menunggu</span>
                        @elseif($loan->status === 'rejected')
                            <span class="badge badge-danger">Ditolak</span>
                        @else
                            <span class="badge badge-secondary">-</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">
                        <div class="empty-state">
                            Tidak ada data peminjaman sesuai filter
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Signature -->
    <div class="signature-section">
        <div class="signature-box">
            <p>{{ date('d F Y') }}</p>
            <p style="font-weight: 600;">{{ auth()->user()->role === 'admin' ? 'Administrator' : 'Petugas Perpustakaan' }}</p>
            <div class="signature-line">
                {{ auth()->user()->name }}
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>Dokumen ini dicetak secara otomatis oleh Sistem Perpustakaan SMK 40</p>
        <p>Dicetak oleh: {{ auth()->user()->name }} pada {{ date('d F Y, H:i') }} WIB</p>
    </div>
</body>
</html>
