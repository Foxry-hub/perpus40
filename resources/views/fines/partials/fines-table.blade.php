<div class="table-responsive">
    <table class="table table-hover">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                @if(Auth::user()->role !== 'peminjam')
                <th>Peminjam</th>
                @endif
                <th>Buku</th>
                <th>Tgl Jatuh Tempo</th>
                <th>Hari Terlambat</th>
                <th>Jumlah Denda</th>
                <th>Status</th>
                <th>Tanggal Bayar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($fines as $fine)
            <tr>
                <td>{{ $fine->id }}</td>
                @if(Auth::user()->role !== 'peminjam')
                <td>{{ $fine->user->name }}</td>
                @endif
                <td>
                    <strong>{{ $fine->loan->book->title }}</strong><br>
                    <small class="text-muted">{{ $fine->loan->book->author }}</small>
                </td>
                <td>{{ $fine->loan->due_date->format('d M Y') }}</td>
                <td>
                    <span class="badge bg-warning">{{ $fine->days_late }} hari</span>
                </td>
                <td>
                    <strong class="text-danger">Rp {{ number_format($fine->amount, 0, ',', '.') }}</strong><br>
                    <small class="text-muted">(Rp 1.000/hari)</small>
                </td>
                <td>
                    @if($fine->paid)
                        <span class="badge badge-paid">
                            <i class="fas fa-check-circle me-1"></i>Sudah Dibayar
                        </span>
                    @else
                        <span class="badge badge-unpaid">
                            <i class="fas fa-times-circle me-1"></i>Belum Dibayar
                        </span>
                    @endif
                </td>
                <td>
                    @if($fine->paid_at)
                        {{ $fine->paid_at->format('d M Y H:i') }}
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
                <td>
                    @if(!$fine->paid)
                        <form action="{{ route('fines.pay', $fine->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin sudah membayar denda ini?')">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-success" title="Tandai Sudah Dibayar">
                                <i class="fas fa-money-bill-wave me-1"></i>Bayar
                            </button>
                        </form>
                    @else
                        <span class="text-muted small">
                            <i class="fas fa-check"></i> Lunas
                        </span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="text-center text-muted py-4">
                    Tidak ada data denda
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
