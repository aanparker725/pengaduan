@extends('layouts.app')
@section('content')
    <h2>Dashboard Siswa</h2>

    Total: {{ $total }} <br>
    Baru: {{ $baru }} <br>
    Diproses: {{ $diproses }} <br>
    Selesai: {{ $selesai }} <br>

    <a href="/siswa/pengaduan">Riwayat</a> |
    <a href="/siswa/pengaduan/create">Buat Pengaduan</a> |
    <a href="/logout">Logout</a>
@endsection
