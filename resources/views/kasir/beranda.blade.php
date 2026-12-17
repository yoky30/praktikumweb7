@extends('layouts.master')

@section('content')
<h1 class="h4 font-weight-bold mb-4">Beranda Kasir</h1>
<div class="card mb-4">
    <div class="card-body p-4">
        Selamat datang, <strong>{{ auth()->user()->username }}</strong>.
    </div>
</div>
@endsection
