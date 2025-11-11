<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('admins')->insert([
            'namaadmin' => 'Saskia Azka Rizki',
            'username' => 'kiash23',
            'notelp' => '089668385554',
            'password' => bcrypt('12345')
        ]);
    }
}
