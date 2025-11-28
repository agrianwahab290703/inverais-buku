<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $categories = [
            [
                'name' => 'Fiksi',
                'description' => 'Buku-buku cerita fiksi seperti novel, cerpen, dll',
                'color' => '#3498db'
            ],
            [
                'name' => 'Non-Fiksi',
                'description' => 'Buku-buku non-fiksi seperti biografi, sejarah, dll',
                'color' => '#e74c3c'
            ]
        ];

        foreach ($categories as $category) {
            \App\Models\Category::create($category);
        }
    }
}
