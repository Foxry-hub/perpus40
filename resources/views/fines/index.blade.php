@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0"><i class="fas fa-exclamation-triangle me-2"></i>Daftar Denda</h5>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Summary Cards -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card border-warning">
                                <div class="card-body">
                                    <h6 class="text-muted mb-2">Total Denda Belum Dibayar</h6>
                                    <h3 class="text-warning mb-0">Rp {{ number_format($totalUnpaid, 0, ',', '.') }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-success">
                                <div class="card-body">
                                    <h6 class="text-muted mb-2">Total Denda Sudah Dibayar</h6>
                                    <h3 class="text-success mb-0">Rp {{ number_format($totalPaid, 0, ',', '.') }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($fines->isEmpty())
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>Tidak ada denda.
                        </div>
                    @else
                        <!-- Filter Tabs -->
                        <ul class="nav nav-tabs mb-3" id="finesTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="all-tab" data-bs-toggle="tab" data-bs-target="#all" type="button">
                                    Semua ({{ $fines->count() }})
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="unpaid-tab" data-bs-toggle="tab" data-bs-target="#unpaid" type="button">
                                    Belum Dibayar ({{ $fines->where('paid', false)->count() }})
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="paid-tab" data-bs-toggle="tab" data-bs-target="#paid" type="button">
                                    Sudah Dibayar ({{ $fines->where('paid', true)->count() }})
                                </button>
                            </li>
                        </ul>

                        <!-- Tab Content -->
                        <div class="tab-content" id="finesTabContent">
                            <!-- All Fines -->
                            <div class="tab-pane fade show active" id="all" role="tabpanel">
                                @include('fines.partials.fines-table', ['fines' => $fines])
                            </div>

                            <!-- Unpaid Fines -->
                            <div class="tab-pane fade" id="unpaid" role="tabpanel">
                                @include('fines.partials.fines-table', ['fines' => $fines->where('paid', false)])
                            </div>

                            <!-- Paid Fines -->
                            <div class="tab-pane fade" id="paid" role="tabpanel">
                                @include('fines.partials.fines-table', ['fines' => $fines->where('paid', true)])
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .badge-unpaid {
        background-color: #dc3545;
    }
    .badge-paid {
        background-color: #28a745;
    }
</style>
@endpush
