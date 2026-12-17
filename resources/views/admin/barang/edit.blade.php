@extends('layouts.master')

@section('title', 'Edit Barang')

@section('content')
<h1 class="h4 font-weight-bold mb-4">Edit Barang</h1>
<div class="row">
    <div class="col-xl-6 col-lg-8">
        <div class="card mb-4">
            <div class="card-body p-4">
                <form method="POST" action="{{ url('/admin/barang/update/'.$barang->id) }}">
                    @csrf
                    @include('admin.barang._form')
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ url('/admin/barang') }}" class="btn btn-link text-muted">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
