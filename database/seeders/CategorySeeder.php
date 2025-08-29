<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['category_name' => 'Fiction', 'description' => 'Fictional works'],
            ['category_name' => 'Fantasy', 'description' => 'Fantasy genre books'],
            ['category_name' => 'Horror', 'description' => 'Horror genre books'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}