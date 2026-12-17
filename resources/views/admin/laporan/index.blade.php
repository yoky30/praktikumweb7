@extends('layouts.master')

@section('title', 'Laporan')

@section('content')
<div class="mb-4">
    <h1 class="h4 font-weight-bold mb-1">Laporan</h1>
    <p class="text-muted mb-0">Cetak rekap data inventaris dalam format PDF.</p>
</div>

<div class="row">
    <div class="col-xl-7 col-lg-9">
        <div class="card mb-4">
            <div class="card-body p-4 d-flex flex-wrap align-items-center justify-content-between">
                <div class="d-flex align-items-center mr-3 mb-3 mb-sm-0">
                    <span class="stat-icon tone-blue mr-3"><i class="fas fa-file-pdf"></i></span>
                    <div>
                        <h2 class="h6 font-weight-bold mb-1">Laporan Data Barang</h2>
                        <p class="text-muted small mb-0">
                            {{ number_format($jumlah_barang, 0, ',', '.') }} jenis barang
                            &middot; {{ number_format($total_stok, 0, ',', '.') }} total stok
                        </p>
                    </div>
                </div>
                <a href="{{ url('/admin/laporan/barang') }}" target="_blank" class="btn btn-primary">
                    <i class="fas fa-print fa-sm mr-1"></i> Cetak Laporan Barang
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
