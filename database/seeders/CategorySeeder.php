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
            'Kebersihan (Cleaning Service)',
            'Servis Elektronik (AC, TV, Kulkas)',
            'Pertukangan & Tukang Bangunan',
            'Otomotif & Bengkel Panggilan',
            'Event Organizer & Fotografi',
            'Jasa Pindahan & Logistik',
            'Kecantikan & Pijat Panggilan',
            'IT, Komputer & Jaringan',
            'Guru Les & Bimbingan Belajar',
            'Jasa Desain Grafis & Multimedia',
            'Tukang Ledeng & Saluran Air',
            'Jasa Perbaikan Atap & Bocor',
            'Jasa Keamanan (Satpam Panggilan)',
            'Jasa Cuci Mobil & Motor (Home Service)',
            'Jasa Perawatan Taman (Gardening)',
            'Jasa Catering & Masak',
            'Jasa Tukang Cukur Panggilan',
            'Jasa Perawatan Hewan (Pet Grooming)',
            'Jasa Pengetikan & Terjemahan',
            'Kategori Lainnya'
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
