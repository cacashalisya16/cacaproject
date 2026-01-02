<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('products')->insert([
            [
                'name' => 'Cushion',
                'description' => 'High Quality',
                'price' => 90000,
                'stock' => 100,
                'created_at' => now(),
                'updated_at' => now(),
            ], 
            [
                'name' => 'LipCream',
                'description' => 'Long Lasting',
                'price' => 50000,
                'stock' => 40,
                'created_at' => now(),
                'updated_at' => now(),
            ], 
            [
                'name' => 'Compact Powder',
                'description' => 'Matte Finish',
                'price' => 100000,
                'stock' => 20,
                'created_at' => now(),
                'updated_at' => now(),
            ], 
            ]);
    }
}
