<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Perangkat Desa',
            'no_hp' => '081234567890',
            'email' => 'admin@gmail.com',
            'password' => 'admin12345',
            'status' => 'approved',
            'role_id' => '1', // 1 = perangkat desa
        ]);

        User::create([
            'name' => 'Muhammad Rezki Alfiannor',
            'no_hp' => '081234567890',
            'email' => 'user01@gmail.com',
            'password' => 'user12345',
            'status' => 'approved',
            'role_id' => '2', // 2 = warga 
        ]);
    }
}
