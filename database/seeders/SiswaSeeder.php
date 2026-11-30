<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Siswa;

class SiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Siswa::insert([
            ['nama' => 'Ahmad Fauzan', 'kelas' => 'XI PPLG 1', 'jurusan' => 'PPLG', 'jenis_kelamin' => 'Laki-laki', 'no_hp' => '081234567801', 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Rizky Pratama', 'kelas' => 'XI PPLG 2', 'jurusan' => 'PPLG', 'jenis_kelamin' => 'Laki-laki', 'no_hp' => '081234567802', 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Dinda Putri', 'kelas' => 'XI PPLG 1', 'jurusan' => 'PPLG', 'jenis_kelamin' => 'Perempuan', 'no_hp' => '081234567803', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
