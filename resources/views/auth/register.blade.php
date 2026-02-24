@extends('layouts.app')
@section('content')
    <h2>Register Siswa</h2>

    <form method="POST">
        @csrf
        Nama <input name="name"><br>
        Email <input name="email"><br>
        Password <input type="password" name="password"><br>
        <button>Daftar</button>
    </form>
@endsection
