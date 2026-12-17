@extends('layouts.master')

@section('title', 'Data Barang')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between mb-4">
    <h1 class="h4 font-weight-bold mb-0">Data Barang</h1>
    <a href="{{ url('/admin/barang/tambah') }}" class="btn btn-primary"><i class="fas fa-plus fa-sm mr-1"></i> Tambah Barang</a>
</div>

<div class="card mb-4">
    <div class="table-responsive">
        <table class="table table-app">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Stok</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($barang as $b)
                    <tr>
                        <td>{{ $barang->firstItem() + $loop->index }}</td>
                        <td>{{ $b->kode }}</td>
                        <td class="font-weight-bold">{{ $b->nama }}</td>
                        <td>{{ $b->stok }}</td>
                        <td class="text-right text-nowrap">
                            <a href="{{ url('/admin/barang/edit/'.$b->id) }}" class="btn btn-soft btn-sm">Edit</a>
                            <form action="{{ url('/admin/barang/delete/'.$b->id) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-soft-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-5">Belum ada data barang.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="table-footer">
        <span>Total {{ $barang->total() }} barang</span>
        {{ $barang->links() }}
    </div>
</div>
@endsection
