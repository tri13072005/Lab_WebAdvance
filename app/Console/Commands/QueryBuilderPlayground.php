<?php

namespace App\Console\Commands;

use App\Models\Category;
use Illuminate\Console\Command;

class QueryBuilderPlayground extends Command
{
    protected $signature = 'app:query-builder-playground {--limit=10 : Number of categories to display}';

    protected $description = 'Show categories and their products using Eloquent query builder';

    public function handle(): int
    {
        $limit = max(1, min((int) $this->option('limit'), 100));
        $categories = Category::query()
            ->with('products')
            ->orderBy('id')
            ->limit($limit)
            ->get();

        foreach ($categories as $category) {
            $this->line('Category name: '.$category->name);
            $this->line('Total products: '.$category->products->count());

            foreach ($category->products as $product) {
                $this->line('--- Product name: '.$product->name);
            }

            $this->line(str_repeat('-', 44));
        }

        return self::SUCCESS;
    }
}
