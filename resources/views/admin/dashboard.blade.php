@extends('layouts.app')

@section('content')
<h2>📊 Dashboard Admin</h2>

<div class="card-grid">

    <div class="card primary">
        <h3>Total Pengaduan</h3>
        <h1>{{ $total }}</h1>
    </div>

    <div class="card warning">
        <h3>Baru</h3>
        <h1>{{ $baru }}</h1>
    </div>

    <div class="card info">
        <h3>Diproses</h3>
        <h1>{{ $diproses }}</h1>
    </div>

    <div class="card success">
        <h3>Selesai</h3>
        <h1>{{ $selesai }}</h1>
    </div>

</div>

<a href="/admin/pengaduan" class="btn btn-dark">Lihat Semua Pengaduan</a>
<a href="/logout" class="btn btn-danger">Logout</a>

@endsection