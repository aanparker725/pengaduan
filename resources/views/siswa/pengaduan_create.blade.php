@extends('layouts.app')
@section('content')
    <h2>Buat Pengaduan</h2>

    <form method="POST" action="/siswa/pengaduan/store" enctype="multipart/form-data">
        @csrf

        Judul <input name="judul"><br>

        Kategori
        <select name="kategori_id">
            @foreach ($kategori as $k)
                <option value="{{ $k->id }}">{{ $k->nama }}</option>
            @endforeach
        </select><br>

        Isi<br>
        <textarea name="isi_laporan"></textarea><br>

        Bukti <input type="file" name="bukti_file"><br>

        <button>Kirim</button>
    </form>
@endsection
