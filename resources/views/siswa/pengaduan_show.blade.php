@extends('layouts.app')
@section('content')
    <h2>{{ $data->judul }}</h2>

    {{ $data->isi_laporan }} <br>

    @if ($data->bukti_file)
        <a href="/storage/{{ $data->bukti_file }}" target="_blank">Lihat Bukti</a>
    @endif

    <h3>Tanggapan</h3>

    @foreach ($data->tanggapans as $t)
        - {{ $t->isi_tanggapan }} <br>
    @endforeach
@endsection
