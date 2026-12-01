<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categoryIds = Category::query()
            ->whereIn('name', ['Cafe', 'Chicken'])
            ->pluck('id', 'name');

        $catalog = [
            ['Cafe', 'Cappuccino', 'Espresso with steamed milk and a soft foam finish.', 35000],
            ['Cafe', 'Latte', 'Espresso balanced with smooth steamed milk.', 39000],
            ['Cafe', 'Espresso', 'A concentrated shot with a rich coffee aroma.', 29000],
            ['Cafe', 'Americano', 'Espresso topped with hot water.', 32000],
            ['Cafe', 'Mocha', 'Espresso, chocolate, and steamed milk.', 42000],
            ['Cafe', 'Caramel Macchiato', 'Espresso and milk finished with caramel.', 45000],
            ['Chicken', 'Chicken Satay Salad', 'Marinated chicken with a punchy peanut satay sauce.', 50000],
            ['Chicken', 'Grilled Chicken Rice', 'Grilled chicken served with steamed rice.', 55000],
            ['Chicken', 'Chicken Sandwich', 'Chicken, fresh vegetables, and house dressing.', 48000],
            ['Chicken', 'Crispy Chicken Bites', 'Crisp chicken pieces served with dipping sauce.', 52000],
            ['Chicken', 'Chicken Caesar Salad', 'Chicken breast, greens, and Caesar dressing.', 56000],
            ['Chicken', 'Chicken Wrap', 'Grilled chicken wrapped with fresh vegetables.', 49000],
        ];

        $now = now();
        $products = [];

        foreach ($catalog as [$category, $name, $description, $price]) {
            $products[] = [
                'name' => $name,
                'description' => $description,
                'price' => $price,
                'currency' => Product::DEFAULT_CURRENCY,
                'display_image_url' => Product::DEFAULT_IMAGE,
                'category_id' => $categoryIds[$category],
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        Product::query()->upsert($products, ['name'], [
            'description',
            'price',
            'currency',
            'display_image_url',
            'category_id',
            'updated_at',
        ]);
    }
}
