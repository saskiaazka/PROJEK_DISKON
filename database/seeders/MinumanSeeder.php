<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MinumanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    DB::table('minuman')->insert([
        [
            'gambar' => 'hotmatcha.jpeg',
            'namaminuman' => 'Hot Matcha Latte',
            'harga' => 18000,
            'stok' => 10
        ],
        [
            'gambar' => 'icedmatchalatte.jpeg',
            'namaminuman' => 'Iced Matcha Latte',
            'harga' => 20000,
            'stok' => 10
        ]
    ]);
}
}
