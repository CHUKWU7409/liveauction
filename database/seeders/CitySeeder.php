<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\City;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    $cities = [
        ['name' => 'Awka', 'state' => 'Anambra', 'slug' => 'awka', 'is_active' => true],
        ['name' => 'Onitsha', 'state' => 'Anambra', 'slug' => 'onitsha', 'is_active' => false],
        ['name' => 'Nnewi', 'state' => 'Anambra', 'slug' => 'nnewi', 'is_active' => false],
        ['name' => 'Lagos', 'state' => 'Lagos', 'slug' => 'lagos', 'is_active' => false],
    ];

    foreach ($cities as $city) {
        City::updateOrCreate(['slug' => $city['slug']], $city);
    }
}
}
