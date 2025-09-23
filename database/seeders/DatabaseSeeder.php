<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Create customer user
        User::factory()->create([
            'name' => 'Customer User',
            'email' => 'customer@example.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
        ]);

        // Create categories
        // $categories = [
        //     ['name' => 'Electronics', 'description' => 'Electronic devices and gadgets'],
        //     ['name' => 'Clothing', 'description' => 'Fashion and apparel'],
        //     ['name' => 'Books', 'description' => 'Books and educational materials'],
        //     ['name' => 'Home & Garden', 'description' => 'Home improvement and garden supplies'],
        //     ['name' => 'Sports', 'description' => 'Sports equipment and accessories'],
        // ];

        // foreach ($categories as $category) {
        //     \App\Models\Category::create($category);
        // }

        // // Create sample products
        // $products = [
        //     [
        //         'name' => 'Smartphone',
        //         'description' => 'Latest smartphone with advanced features',
        //         'price' => 599.99,
        //         'stock' => 50,
        //         'category_id' => 1,
        //     ],
        //     [
        //         'name' => 'Laptop',
        //         'description' => 'High-performance laptop for work and gaming',
        //         'price' => 1299.99,
        //         'stock' => 25,
        //         'category_id' => 1,
        //     ],
        //     [
        //         'name' => 'T-Shirt',
        //         'description' => 'Comfortable cotton t-shirt',
        //         'price' => 19.99,
        //         'stock' => 100,
        //         'category_id' => 2,
        //     ],
        //     [
        //         'name' => 'Jeans',
        //         'description' => 'Classic blue jeans',
        //         'price' => 79.99,
        //         'stock' => 75,
        //         'category_id' => 2,
        //     ],
        //     [
        //         'name' => 'Programming Book',
        //         'description' => 'Learn programming with this comprehensive guide',
        //         'price' => 49.99,
        //         'stock' => 30,
        //         'category_id' => 3,
        //     ],
        // ];

        // foreach ($products as $product) {
        //     \App\Models\Product::create($product);
        // }
    }
}
