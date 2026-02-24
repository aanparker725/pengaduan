@extends('layouts.app')
@section('content')

<h2>Riwayat Pengaduan</h2>

@foreach($data as $d)

<b>{{ $d->judul }}</b><br>

Status:
@if($d->status=='baru') <span class="red">BARU</span> @endif
@if($d->status=='diproses') <span class="yellow">DIPROSES</span> @endif
@if($d->status=='selesai') <span class="green">SELESAI</span> @endif

<br>
<a href="/siswa/pengaduan/{{ $d->id }}">Detail</a>
<hr>

@endforeach

{{ $data->links() }}

@endsection