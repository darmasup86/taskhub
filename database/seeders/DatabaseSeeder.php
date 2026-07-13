<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\BalaiPusat;
use App\Models\PegawaiProfile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Data Master Unit Kerja (Pusat & 3 Balai)
        $pusat = BalaiPusat::create(['nama_unit' => 'Pusat BRMP-PKH', 'kode_unit' => 'PUSAT', 'alamat' => 'Jl. Pusat Pemerintahan']);
        $balai1 = BalaiPusat::create(['nama_unit' => 'Balai Wilayah I', 'kode_unit' => 'BALAI_01', 'alamat' => 'Jl. Balai Satu']);
        $balai2 = BalaiPusat::create(['nama_unit' => 'Balai Wilayah II', 'kode_unit' => 'BALAI_02', 'alamat' => 'Jl. Balai Dua']);
        $balai3 = BalaiPusat::create(['nama_unit' => 'Balai Wilayah III', 'kode_unit' => 'BALAI_03', 'alamat' => 'Jl. Balai Tiga']);

        // 2. Buat Akun Super Admin (Berada di Pusat)
        User::create([
            'name' => 'Super Admin BRMP',
            'email' => 'superadmin@brmp.go.id',
            'password' => Hash::make('password'), // Password default: password
            'role' => 'super_admin',
            'balai_pusat_id' => $pusat->id,
        ]);

        // 3. Buat Akun Admin Kepegawaian (Contoh di Balai 1)
        User::create([
            'name' => 'Admin SDM Balai 1',
            'email' => 'admin.balai1@brmp.go.id',
            'password' => Hash::make('password'),
            'role' => 'admin_kepegawaian',
            'balai_pusat_id' => $balai1->id,
        ]);

        // 4. Buat Akun Katimker (Contoh di Balai 1)
        $katimker = User::create([
            'name' => 'Bapak Katimker',
            'email' => 'katimker@brmp.go.id',
            'password' => Hash::make('password'),
            'role' => 'katimker',
            'balai_pusat_id' => $balai1->id,
        ]);

        // 5a. Buat Profil Detail untuk Katimker (Data PPK yang tampil di kartu Pejabat Penilai)
        PegawaiProfile::create([
            'user_id' => $katimker->id,
            'ni_pppk' => '196806271989031003',
            'pangkat_golongan' => 'Penata / III-c',
            'tmt_golongan' => '2018-01-01',
            'jabatan_sekarang' => 'Analis Sumber Daya Manusia Aparatur Ahli Muda',
            'tmt_jabatan' => '2018-01-01',
        ]);

        // 5. Buat Akun Pegawai PPPK Paruh Waktu (Bawahan Katimker di atas)
        $pegawai = User::create([
            'name' => 'Santy PPPK',
            'email' => 'santy@brmp.go.id',
            'password' => Hash::make('password'),
            'role' => 'pppk_paruh_waktu',
            'balai_pusat_id' => $balai1->id,
            'katimker_id' => $katimker->id, // Mengikat ke Katimker
        ]);

        // 6. Buat Profil Detail untuk Pegawai tersebut (Untuk dicetak di Cover PDF nanti)
        PegawaiProfile::create([
            'user_id' => $pegawai->id,
            'ni_pppk' => '196506051992031002', // Mengikuti referensi gambar
            'pangkat_golongan' => 'Penata Muda / IX',
            'tmt_golongan' => '2024-01-01',
            'jabatan_sekarang' => 'Operator Layanan Operasional',
            'tmt_jabatan' => '2024-01-01',
        ]);
    }
}
