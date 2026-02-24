@extends('layouts.app')
@section('content')
    <h2>List Pengaduan</h2>

    <form>
        <input name="search" placeholder="Cari judul">
        <select name="status">
            <option value="">Semua</option>
            <option>baru</option>
            <option>diproses</option>
            <option>selesai</option>
        </select>
        <button>Filter</button>
    </form>

    @foreach ($data as $d)
        <b>{{ $d->judul }}</b>
        ({{ $d->user->name }})
        <a href="/admin/pengaduan/{{ $d->id }}">Detail</a>
        <hr>
    @endforeach

    {{ $data->links() }}
@endsection
