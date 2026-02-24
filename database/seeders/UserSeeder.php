<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@mail.com',
            'password' => Hash::make('2'),
            'role' => 'admin'
        ]);


        for ($i = 1; $i <= 3; $i++) {
            User::create([
                'name' => 'Siswa' . $i,
                'email' => 'siswa' . $i . '@mail.com',
                'password' => Hash::make('123456'),
                'role' => 'siswa'
            ]);
        }
    }
}
