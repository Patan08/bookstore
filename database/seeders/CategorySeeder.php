<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = ['Novel', 'Komik', 'Teknologi', 'Sains', 'Bisnis', 'Fiksi', 'Anak-anak'];

        foreach ($categories as $name) {
            Category::create(['name' => $name]);
        }
    }
}
