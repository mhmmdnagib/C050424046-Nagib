<?php

namespace Database\Seeders;

use App\Models\Pasien;
use Illuminate\Database\Seeder;

class PasienSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pasiens = [
            ['nama_pasien' => 'Muhammad Ali', 'no_rm' => 'RM001', 'jenis_kelamin' => 'Laki-laki', 'tanggal_lahir' => '1990-05-15', 'no_telepon' => '082234567890', 'alamat' => 'Jl. Merdeka No. 100'],
            ['nama_pasien' => 'Siti Nur Azizah', 'no_rm' => 'RM002', 'jenis_kelamin' => 'Perempuan', 'tanggal_lahir' => '1995-08-22', 'no_telepon' => '082234567891', 'alamat' => 'Jl. Sudirman No. 200'],
            ['nama_pasien' => 'Budi Hermawan', 'no_rm' => 'RM003', 'jenis_kelamin' => 'Laki-laki', 'tanggal_lahir' => '1988-03-10', 'no_telepon' => '082234567892', 'alamat' => 'Jl. Gatot Subroto No. 300'],
            ['nama_pasien' => 'Rini Sugiyanti', 'no_rm' => 'RM004', 'jenis_kelamin' => 'Perempuan', 'tanggal_lahir' => '1992-11-30', 'no_telepon' => '082234567893', 'alamat' => 'Jl. Ahmad Yani No. 400'],
            ['nama_pasien' => 'Andi Wijaya', 'no_rm' => 'RM005', 'jenis_kelamin' => 'Laki-laki', 'tanggal_lahir' => '1998-07-18', 'no_telepon' => '082234567894', 'alamat' => 'Jl. Diponegoro No. 500'],
            ['nama_pasien' => 'Dina Marlina', 'no_rm' => 'RM006', 'jenis_kelamin' => 'Perempuan', 'tanggal_lahir' => '1993-02-25', 'no_telepon' => '082234567895', 'alamat' => 'Jl. Imam Bonjol No. 600'],
            ['nama_pasien' => 'Reza Ramadhan', 'no_rm' => 'RM007', 'jenis_kelamin' => 'Laki-laki', 'tanggal_lahir' => '1996-09-05', 'no_telepon' => '082234567896', 'alamat' => 'Jl. Achmad Yani No. 700'],
            ['nama_pasien' => 'Maya Kusuma Dewi', 'no_rm' => 'RM008', 'jenis_kelamin' => 'Perempuan', 'tanggal_lahir' => '1991-12-12', 'no_telepon' => '082234567897', 'alamat' => 'Jl. Pemuda No. 800'],
        ];

        foreach ($pasiens as $pasien) {
            Pasien::create($pasien);
        }
    }
}
