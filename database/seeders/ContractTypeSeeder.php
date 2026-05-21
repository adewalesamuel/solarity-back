<?php

namespace Database\Seeders;

use App\Solarity\Solarity;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ContractTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('contract_types')->insert([
            'name' => Solarity::SOLARITY_PLUS_CONTRACT_NAME,
            'description' => null,
            'template_file_url' => null,
            'signature_img_url' => null,
        ]);
    }
}
