<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // Admin user
        DB::table('users')->updateOrInsert(
            ['email' => 'admin@cv-sinalsal.test'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone_number' => '081234567890',
                'email_verified_at' => $now,
                'remember_token' => Str::random(10),
                'updated_at' => $now,
                'created_at' => $now,
            ]
        );

        // 20 Pelanggan riil (password: password)
        $customers = [
            ['name' => 'Customer Demo', 'email' => 'customer@cv-sinalsal.test', 'phone' => '089876543210'],
            ['name' => 'Budi Santoso', 'email' => 'budi.santoso@example.com', 'phone' => '081212345678'],
            ['name' => 'Siti Rahma', 'email' => 'siti.rahma@example.com', 'phone' => '081223344556'],
            ['name' => 'Andi Wijaya', 'email' => 'andi.wijaya@example.com', 'phone' => '081234567891'],
            ['name' => 'Dewi Lestari', 'email' => 'dewi.lestari@example.com', 'phone' => '081298765432'],
            ['name' => 'Rudi Hartono', 'email' => 'rudi.hartono@example.com', 'phone' => '082112223333'],
            ['name' => 'Ani Pratiwi', 'email' => 'ani.pratiwi@example.com', 'phone' => '082133344455'],
            ['name' => 'Fajar Maulana', 'email' => 'fajar.maulana@example.com', 'phone' => '082144455566'],
            ['name' => 'Lina Kurnia', 'email' => 'lina.kurnia@example.com', 'phone' => '082155566677'],
            ['name' => 'Agus Saputra', 'email' => 'agus.saputra@example.com', 'phone' => '083112233445'],
            ['name' => 'Rina Marlina', 'email' => 'rina.marlina@example.com', 'phone' => '083122334455'],
            ['name' => 'Yoga Prabowo', 'email' => 'yoga.prabowo@example.com', 'phone' => '083133345556'],
            ['name' => 'Nia Kartika', 'email' => 'nia.kartika@example.com', 'phone' => '083144456667'],
            ['name' => 'Hendra Gunawan', 'email' => 'hendra.gunawan@example.com', 'phone' => '083155567778'],
            ['name' => 'Mega Sari', 'email' => 'mega.sari@example.com', 'phone' => '085211223344'],
            ['name' => 'Dodi Firmansyah', 'email' => 'dodi.firmansyah@example.com', 'phone' => '085222334455'],
            ['name' => 'Putri Ananda', 'email' => 'putri.ananda@example.com', 'phone' => '085233345566'],
            ['name' => 'Rizky Ramadhan', 'email' => 'rizky.ramadhan@example.com', 'phone' => '085244456677'],
            ['name' => 'Silvia Wulandari', 'email' => 'silvia.wulandari@example.com', 'phone' => '085255567788'],
            ['name' => 'Bayu Setiawan', 'email' => 'bayu.setiawan@example.com', 'phone' => '085266678899'],
        ];

        DB::table('users')->upsert(
            array_map(function ($c) use ($now) {
                return [
                    'name' => $c['name'],
                    'email' => $c['email'],
                    'password' => Hash::make('password'),
                    'role' => 'customer',
                    'phone_number' => $c['phone'],
                    'email_verified_at' => $now,
                    'remember_token' => Str::random(10),
                    'updated_at' => $now,
                    'created_at' => $now,
                ];
            }, $customers),
            ['email'],
            ['name', 'password', 'role', 'phone_number', 'email_verified_at', 'remember_token', 'updated_at']
        );
    }
}
