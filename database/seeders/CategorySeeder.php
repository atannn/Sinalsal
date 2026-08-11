<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $categories = [
            ['name' => 'Panel Surya'],
            ['name' => 'Inverter'],
            ['name' => 'Baterai'],
            ['name' => 'Controller / Charger'],
            ['name' => 'Aksesori Solar']
        ];

        foreach ($categories as $cat) {
            $slug = Str::slug($cat['name']);
            DB::table('categories')->updateOrInsert(
                ['slug' => $slug],
                [
                    'name' => $cat['name'],
                    'image' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }
}