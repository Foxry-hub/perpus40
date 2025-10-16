@extends('layouts.app')

@section('title', 'Detail Akun')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-user me-2 text-primary"></i>
                            Detail Akun
                        </h5>
                        <div>
                            <a href="{{ route('admin.user-profiles.index') }}" class="btn btn-secondary btn-sm me-2">
                                <i class="fas fa-arrow-left me-2"></i>Kembali
                            </a>
                            <a href="{{ route('admin.user-profiles.edit', $profile) }}" class="btn btn-warning btn-sm text-white">
                                <i class="fas fa-edit me-2"></i>Edit
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th style="width: 200px">Email</th>
                            <td>{{ $profile->user->email }}</td>
                        </tr>
                        <tr>
                            <th>Nama Lengkap</th>
                            <td>{{ $profile->full_name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>NISN</th>
                            <td>{{ $profile->nisn ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Lahir</th>
                            <td>{{ $profile->birth_date ? $profile->birth_date->format('d/m/Y') : '-' }}</td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td>{{ $profile->address ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Status Data</th>
                            <td>
                                @if($profile->is_complete)
                                    <span class="badge bg-success">Lengkap</span>
                                @else
                                    <span class="badge bg-warning text-dark">Belum Lengkap</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Bergabung Sejak</th>
                            <td>{{ $profile->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection