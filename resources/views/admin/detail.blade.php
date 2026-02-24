@extends('layouts.app')
@section('content')
    <h2>{{ $data->judul }}</h2>

    {{ $data->isi_laporan }} <br>

    <form method="POST" action="/admin/pengaduan/{{ $data->id }}/status">
        @csrf
        <select name="status">
            <option>baru</option>
            <option>diproses</option>
            <option>selesai</option>
        </select>
        <button>Ubah Status</button>
    </form>

    <h3>Balas</h3>

    <form method="POST" action="/admin/pengaduan/{{ $data->id }}/balas">
        @csrf
        <textarea name="isi_tanggapan"></textarea>
        <button>Kirim</button>
    </form>
@endsection
