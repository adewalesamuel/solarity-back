<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('product_categories')->insert([
            'display_img_url' => '',
            'logo_img_url' => '',
            'name' => 'Panneaux solaires',
            'description' => '',
            'slug' => 'panneaux-solaires',
            'product_category_id' => null,
        ]);
    }
}
