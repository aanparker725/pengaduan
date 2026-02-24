<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\Tanggapan;
use Illuminate\Http\Request;

class AdminPengaduanController extends Controller
{
    public function dashboard()
    {
        $total = Pengaduan::count();
        $baru = Pengaduan::where('status', 'baru')->count();
        $diproses = Pengaduan::where('status', 'diproses')->count();
        $selesai = Pengaduan::where('status', 'selesai')->count();

        return view('admin.dashboard', compact('total', 'baru', 'diproses', 'selesai'));
    }

    public function index(Request $r)
    {
        $q = Pengaduan::with('user', 'kategori');

        if ($r->status) {
            $q->where('status', $r->status);
        }

        if ($r->search) {
            $q->where('judul', 'like', '%' . $r->search . '%');
        }

        $data = $q->latest()->paginate(7);

        return view('admin.list', compact('data'));
    }

    public function show($id)
    {
        $data = Pengaduan::with('user', 'kategori', 'tanggapans')
            ->findOrFail($id);

        return view('admin.detail', compact('data'));
    }

    public function balas(Request $r, $id)
    {
        $r->validate([
            'isi_tanggapan' => 'required'
        ]);

        Tanggapan::create([
            'pengaduan_id' => $id,
            'admin_id' => session('user')->id,
            'isi_tanggapan' => $r->isi_tanggapan
        ]);

        return back()->with('success', 'Tanggapan dikirim');
    }

    public function updateStatus(Request $r, $id)
    {
        Pengaduan::findOrFail($id)
            ->update(['status' => $r->status]);

        return back()->with('success', 'Status diupdate');
    }
}
