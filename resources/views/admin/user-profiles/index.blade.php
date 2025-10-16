@extends('layouts.app')

@section('title', 'Riwayat Akun')

@section('content')
<div class="container py-4">
    <h1 class="mb-4 text-primary">
        <i class="fas fa-users me-2"></i>Riwayat Akun
    </h1>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            @if($profiles->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Email</th>
                                <th>Nama</th>
                                <th>NISN</th>
                                <th>Status</th>
                                <th>Bergabung</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($profiles as $profile)
                                <tr>
                                    <td>{{ $loop->iteration + ($profiles->currentPage() - 1) * $profiles->perPage() }}</td>
                                    <td>{{ $profile->user->email }}</td>
                                    <td>{{ $profile->full_name ?? '-' }}</td>
                                    <td>{{ $profile->nisn ?? '-' }}</td>
                                    <td>
                                        @if($profile->is_complete)
                                            <span class="badge bg-success">Lengkap</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Belum Lengkap</span>
                                        @endif
                                    </td>
                                    <td>{{ $profile->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.user-profiles.show', $profile) }}" 
                                                class="btn btn-sm btn-info text-white" title="Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.user-profiles.edit', $profile) }}" 
                                                class="btn btn-sm btn-warning text-white" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-danger" title="Hapus"
                                                onclick="confirmDelete({{ $profile->id }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                        <form id="delete-form-{{ $profile->id }}" 
                                            action="{{ route('admin.user-profiles.destroy', $profile) }}" 
                                            method="POST" class="d-none">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $profiles->links() }}
                </div>
            @else
                <p class="text-muted text-center mb-0">Belum ada data akun yang terdaftar.</p>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
function confirmDelete(id) {
    if (confirm('Apakah Anda yakin ingin menghapus data akun ini?')) {
        document.getElementById('delete-form-' + id).submit();
    }
}
</script>
@endpush
@endsection