<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // Seed user
        DB::table('users')->insert([
            'username' => 'admin',
            'password' => Hash::make('password'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Seed rumah sakit
        DB::table('rumah_sakit')->insert([
            [
                'nama_rumah_sakit' => 'RSUD Dr. Soetomo',
                'alamat' => 'Jl. Mayjen Prof. Dr. Moestopo No.6-8, Surabaya',
                'email' => 'info@rsudsoetomo.com',
                'telepon' => '031-5501076',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);

        // Seed pasien
        DB::table('pasien')->insert([
            [
                'nama_pasien' => 'Budi Santoso',
                'alamat' => 'Jl. Raya Darmo No.123, Surabaya',
                'no_telp' => '081234567890',
                'rumah_sakit_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
