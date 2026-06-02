<?php

namespace Database\Seeders;

use App\Models\Job;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@jobfinder.test'],
            ['name' => 'Admin JobFinder', 'password' => 'password', 'role' => 'admin']
        );

        User::updateOrCreate(
            ['email' => 'user@jobfinder.test'],
            ['name' => 'User Demo', 'password' => 'password', 'role' => 'user']
        );

        $jobs = [
            ['Software Developer', 'Nusantara Tech', 'Jakarta', 'Rp 8.000.000 - Rp 12.000.000', 'Full Time', 'it', 'Membangun dan memelihara aplikasi web menggunakan PHP, MySQL, HTML, CSS, dan JavaScript.'],
            ['Desainer Grafis', 'Kreasi Visual Studio', 'Bandung', 'Rp 5.000.000 - Rp 7.000.000', 'Full Time', 'desainkreatif', 'Membuat kebutuhan desain digital untuk media sosial, promosi, dan materi branding perusahaan.'],
            ['Staff Keuangan', 'Prima Finance', 'Surabaya', 'Rp 4.500.000 - Rp 6.500.000', 'Full Time', 'keuangan', 'Mengelola laporan keuangan, pencatatan transaksi, dan membantu proses administrasi akuntansi.'],
            ['Teknisi Lapangan', 'Indo Engineering', 'Semarang', 'Rp 4.000.000 - Rp 6.000.000', 'Part Time', 'teknik', 'Melakukan instalasi, perawatan, dan pengecekan peralatan teknis di lokasi pelanggan.'],
            ['Tutor Matematika', 'Bimbel Cerdas', 'Yogyakarta', 'Rp 75.000 / jam', 'Freelance', 'pendidikan', 'Mengajar siswa SMP dan SMA secara online maupun offline sesuai jadwal kelas.'],
            ['Asisten Klinik', 'Klinik Sehat Bersama', 'Depok', 'Rp 3.800.000 - Rp 5.000.000', 'Full Time', 'kesehatan', 'Membantu administrasi pasien, jadwal dokter, dan kebutuhan operasional klinik.'],
        ];

        foreach ($jobs as [$title, $company, $location, $salary, $type, $category, $description]) {
            Job::updateOrCreate(
                ['title' => $title, 'company' => $company],
                compact('location', 'salary', 'type', 'category', 'description') + ['admin_id' => $admin->id]
            );
        }
    }
}
