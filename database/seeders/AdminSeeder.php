<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('admins')->insert([
            'profile_img_url' => '',
            'name' => 'admin',
            'email' => 'admin@solarity-france.com',
            'password' => Hash::make('solarity2024'),
            'is_active' => true,
            'role_id' => null,
            'created_at' => Carbon::now()
        ]);
    }
}
