<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'name' => 'Admin Sistem',
                'email' => 'admin@example.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Staff Pembimbing',
                'email' => 'staff@example.com',
                'password' => Hash::make('staff123'),
                'role' => 'staff',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Ali Magang',
                'email' => 'ali@example.com',
                'password' => Hash::make('ali123'),
                'role' => 'pemagang',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Budi Magang',
                'email' => 'budi@example.com',
                'password' => Hash::make('budi123'),
                'role' => 'pemagang',
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }
}
