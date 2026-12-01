<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $categories = [];

        for ($number = 1; $number <= 1000; $number++) {
            $name = match ($number) {
                1 => 'Cafe',
                2 => 'Chicken',
                default => sprintf('Category %04d', $number),
            };

            $categories[] = [
                'name' => $name,
                'description' => $number <= 2 ? '' : 'Coffee Shop sample category '.$number,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        Category::query()->upsert($categories, ['name'], ['description', 'updated_at']);
    }
}
