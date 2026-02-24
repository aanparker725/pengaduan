<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }


    public function login(Request $r)
    {
        $r->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);


        $user = User::where('email', $r->email)->first();


        if (!$user || !Hash::check($r->password, $user->password)) {
            return back()->with('error', 'Login gagal');
        }


        session(['user' => $user]);


        if ($user->role == 'admin') {
            return redirect('/admin/dashboard');
        }


        return redirect('/siswa/dashboard');
    }


    public function showRegister()
    {
        return view('auth.register');
    }


    public function register(Request $r)
    {
        $r->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6'
        ]);


        User::create([
            'name' => $r->name,
            'email' => $r->email,
            'password' => Hash::make($r->password),
            'role' => 'siswa'
        ]);


        return redirect('/login')->with('success', 'Register berhasil');
    }


    public function logout()
    {
        session()->forget('user');
        return redirect('/login');
    }
}
