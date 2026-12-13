<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
  public function run(): void
{
    $categories = [
        ['name' => 'Phones', 'slug' => 'phones', 'sort_order' => 1],
        ['name' => 'Laptops', 'slug' => 'laptops', 'sort_order' => 2],
        ['name' => 'Tablets', 'slug' => 'tablets', 'sort_order' => 3],
        ['name' => 'Accessories', 'slug' => 'accessories', 'sort_order' => 4],
        ['name' => 'TVs and electronics', 'slug' => 'tvs-and-electronics', 'sort_order' => 5],
        ['name' => 'Home appliances', 'slug' => 'home-appliances', 'sort_order' => 6],
    ];

    foreach ($categories as $category) {
        Category::updateOrCreate(['slug' => $category['slug']], $category);
    }
}
}
