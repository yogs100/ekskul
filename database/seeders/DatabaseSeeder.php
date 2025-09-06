<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Level;
use App\Models\Siswa;
use App\Models\Pelatih;
use App\Models\Pembina;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        Level::create([
            'level' => 'Admin'
        ]);

        Level::create([
            'level' => 'Pembina'
        ]);

        Level::create([
            'level' => 'Pelatih'
        ]);

        Level::create([
            'level' => 'Siswa'
        ]);

        Admin::create([
            'nama' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('password'),
            'level_id' => 1,
        ]);

        Pembina::create([
            'nip' => 123456123456123456,
            'nama' => 'Pembina',
            'jenis_kelamin' => 'Laki-Laki',
            'nohp' => '08123456789',
            'alamat' => 'Indonesia',
            'email' => 'pembina01@gmail.com',
            'password' => bcrypt('password'),
            'level_id' => 2,
        ]);

        Siswa::create([
            'nis' => '1000',
            'nama' => 'Siswa',
            'jenis_kelamin' => 'Laki-Laki',
            'kelas' => 'X-1',
            'nohp' => '08123456789',
            'alamat' => 'Indonesia',
            'email' => 'siswa@gmail.com',
            'password' => bcrypt('password'),
            'level_id' => 4,
        ]);
    }
}
