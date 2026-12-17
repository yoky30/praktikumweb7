@extends('layouts.master')

@section('content')
<div class="mb-4">
    <h1 class="h4 font-weight-bold mb-1">Dashboard</h1>
    <p class="text-muted mb-0">Ringkasan data inventaris.</p>
</div>

<div class="row">
    @foreach ([
        ['Jumlah Barang', $jumlah_barang, 'fa-box', 'tone-blue'],
        ['Total Stok', $total_stok, 'fa-layer-group', 'tone-green'],
        ['Stok Menipis (≤ 5)', $stok_menipis, 'fa-exclamation-triangle', 'tone-amber'],
        ['Jumlah Pengguna', $jumlah_pengguna, 'fa-users', 'tone-violet'],
    ] as [$label, $nilai, $ikon, $warna])
        <div class="col-xl-3 col-sm-6 mb-4">
            <div class="card stat h-100">
                <div class="card-body">
                    <div>
                        <small>{{ $label }}</small>
                        <strong>{{ number_format($nilai, 0, ',', '.') }}</strong>
                    </div>
                    <span class="stat-icon {{ $warna }}"><i class="fas {{ $ikon }}"></i></span>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
