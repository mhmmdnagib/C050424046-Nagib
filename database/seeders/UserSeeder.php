<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Pasien;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all pasiens
        $pasiens = Pasien::all();

        foreach ($pasiens as $pasien) {
            // Create user for each pasien
            $user = User::create([
                'name' => $pasien->nama_pasien,
                'email' => strtolower(str_replace(' ', '', $pasien->nama_pasien)) . '@pasien.com',
                'password' => Hash::make('password123'),
            ]);

            // Update pasien with user_id
            $pasien->update(['user_id' => $user->id]);
        }

        // Create one demo user
        $demoUser = User::create([
            'name' => 'Demo Pasien',
            'email' => 'pasien@demo.com',
            'password' => Hash::make('password'),
        ]);

        Pasien::create([
            'user_id' => $demoUser->id,
            'nama_pasien' => 'Demo Pasien',
            'no_rm' => 'RM999',
            'jenis_kelamin' => 'Laki-laki',
            'tanggal_lahir' => '1995-01-01',
            'no_telepon' => '081234567890',
            'alamat' => 'Jl. Demo No. 999',
            'nama_ibu' => 'Ibu Demo',
        ]);
    }
}
