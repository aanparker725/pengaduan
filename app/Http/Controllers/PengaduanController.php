<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\Kategori;
use Illuminate\Http\Request;

class PengaduanController extends Controller
{
    public function dashboard()
    {
        $userId = session('user')->id;

        $total = Pengaduan::where('user_id', $userId)->count();
        $baru = Pengaduan::where('user_id', $userId)->where('status', 'baru')->count();
        $diproses = Pengaduan::where('user_id', $userId)->where('status', 'diproses')->count();
        $selesai = Pengaduan::where('user_id', $userId)->where('status', 'selesai')->count();

        return view('siswa.dashboard', compact('total', 'baru', 'diproses', 'selesai'));
    }

    public function index()
    {
        $data = Pengaduan::where('user_id', session('user')->id)
            ->latest()
            ->paginate(5);

        return view('siswa.pengaduan_index', compact('data'));
    }

    public function create()
    {
        $kategori = Kategori::all();
        return view('siswa.pengaduan_create', compact('kategori'));
    }

    public function store(Request $r)
    {
        $r->validate([
            'judul' => 'required',
            'kategori_id' => 'required',
            'isi_laporan' => 'required',
            'bukti_file' => 'nullable|file|mimes:jpg,png,pdf|max:2048'
        ]);

        $filePath = null;

        if ($r->hasFile('bukti_file')) {
            $filePath = $r->file('bukti_file')->store('bukti', 'public');
        }

        Pengaduan::create([
            'user_id' => session('user')->id,
            'kategori_id' => $r->kategori_id,
            'judul' => $r->judul,
            'isi_laporan' => $r->isi_laporan,
            'bukti_file' => $filePath
        ]);

        return redirect('/siswa/pengaduan')->with('success', 'Pengaduan terkirim');
    }

    public function show($id)
    {
        $data = Pengaduan::with('tanggapans')
            ->where('user_id', session('user')->id)
            ->findOrFail($id);

        return view('siswa.pengaduan_show', compact('data'));
    }
}
