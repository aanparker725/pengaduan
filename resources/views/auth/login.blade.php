@extends('layouts.app')
@section('content')
    <h2>Login</h2>

    <form method="POST">
        @csrf
        Email <input name="email"><br>
        Password <input type="password" name="password"><br>
        <button>Login</button>
    </form>

    <a href="/register">Register</a>
@endsection
