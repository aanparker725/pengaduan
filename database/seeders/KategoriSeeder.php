<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $data = ['Fasilitas', 'Guru', 'Kebersihan', 'Keamanan'];


        foreach ($data as $d) {
            Kategori::create(['nama' => $d]);
        }
    }
}
