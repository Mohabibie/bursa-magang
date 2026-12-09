<?php

namespace Database\Seeders;

use App\Models\{User, Company, Vacancy};
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create(['name' => 'Admin', 'email' => 'admin@bursa.test',
            'password' => Hash::make('password'), 'role' => 'admin']);

        $cu = User::create(['name' => 'PT Maju Jaya', 'email' => 'company@bursa.test',
            'password' => Hash::make('password'), 'role' => 'company']);
        $company = Company::create(['user_id' => $cu->id, 'nama_perusahaan' => 'PT Maju Jaya',
            'alamat' => 'Tangerang Selatan', 'deskripsi' => 'Perusahaan software house']);

        Vacancy::create(['company_id' => $company->id, 'judul' => 'Magang Web Developer',
            'deskripsi' => 'Membantu pengembangan aplikasi Laravel.', 'lokasi' => 'Pamulang',
            'tipe' => 'magang', 'deadline' => now()->addMonth(), 'status' => 'buka']);

        User::create(['name' => 'Mahasiswa Contoh', 'email' => 'mhs@bursa.test',
            'password' => Hash::make('password'), 'role' => 'applicant']);
    }
}
