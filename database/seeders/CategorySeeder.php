<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cats = [
            'Kebersihan',
            'Servis Elektronik',
            'Pertukangan & Renovasi',
            'Otomotif',
            'Event & Fotografi',
            'Jasa Pindahan',
            'Kecantikan & Pijat',
            'IT & Jaringan',
            'Lainnya'
        ];
        
        foreach($cats as $c) {
            \Illuminate\Support\Facades\DB::table('categories')->insert(['name' => $c]);
        }

        // Dummy subcategory to bypass foreign key without complex forms
        \Illuminate\Support\Facades\DB::table('subcategories')->insert([
            'category_id' => 1,
            'name' => 'Lainnya'
        ]);
    }
}
