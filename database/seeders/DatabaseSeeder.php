<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\RumahSakit;
use App\Models\Pasien;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seed User
        User::create([
            'username' => 'admin',
            'password' => Hash::make('password'),
        ]);

        // Seed Rumah Sakit
        $rs1 = RumahSakit::create([
            'nama_rumah_sakit' => 'RS Harapan Sehat',
            'alamat' => 'Jl. Sudirman No. 123, Jakarta',
            'email' => 'info@rsharapansehat.com',
            'telepon' => '021-1234567',
        ]);

        $rs2 = RumahSakit::create([
            'nama_rumah_sakit' => 'RS Permata Bunda',
            'alamat' => 'Jl. Gatot Subroto No. 45, Bandung',
            'email' => 'contact@rspermatabunda.com',
            'telepon' => '022-9876543',
        ]);

        $rs3 = RumahSakit::create([
            'nama_rumah_sakit' => 'RS Sehat Sentosa',
            'alamat' => 'Jl. Ahmad Yani No. 78, Surabaya',
            'email' => 'admin@rssehatsentosa.com',
            'telepon' => '031-5554321',
        ]);

        // Seed Pasien
        Pasien::create([
            'nama_pasien' => 'Budi Santoso',
            'alamat' => 'Jl. Melati No. 10, Jakarta',
            'no_telpon' => '081234567890',
            'rumah_sakit_id' => $rs1->id,
        ]);

        Pasien::create([
            'nama_pasien' => 'Siti Nurhaliza',
            'alamat' => 'Jl. Mawar No. 15, Bandung',
            'no_telpon' => '082345678901',
            'rumah_sakit_id' => $rs2->id,
        ]);

        Pasien::create([
            'nama_pasien' => 'Ahmad Fauzi',
            'alamat' => 'Jl. Kenanga No. 20, Jakarta',
            'no_telpon' => '083456789012',
            'rumah_sakit_id' => $rs1->id,
        ]);

        Pasien::create([
            'nama_pasien' => 'Dewi Lestari',
            'alamat' => 'Jl. Anggrek No. 25, Surabaya',
            'no_telpon' => '084567890123',
            'rumah_sakit_id' => $rs3->id,
        ]);
    }
}
