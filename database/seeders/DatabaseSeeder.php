<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $electronics = Category::create(['name' => 'Electronics', 'description' => 'Gadgets and devices']);
        $books = Category::create(['name' => 'Books', 'description' => 'Printed and digital books']);
        $clothing = Category::create(['name' => 'Clothing', 'description' => 'Apparel and accessories']);

        $laptop = Product::create(['name' => 'Laptop', 'description' => 'High performance laptop', 'price' => 999.99]);
        $smartphone = Product::create(['name' => 'Smartphone', 'description' => 'Latest model', 'price' => 699.99]);
        $novel = Product::create(['name' => 'The Great Novel', 'description' => 'Bestseller', 'price' => 19.99]);

        // Attach categories to products
        $laptop->categories()->attach([$electronics->id]);
        $smartphone->categories()->attach([$electronics->id]);
        $novel->categories()->attach([$books->id]);
    }
}