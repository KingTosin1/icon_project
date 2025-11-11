<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Vendor;
use App\Models\Rider;
use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create Vendor User
        $vendorUser = User::create([
            'name' => 'Vendor User',
            'email' => 'vendor@example.com',
            'password' => Hash::make('password'),
            'role' => 'vendor',
        ]);

        // Create Vendor Profile
        Vendor::create([
            'user_id' => $vendorUser->id,
            'shop_name' => 'Sample Vendor Store',
            'shop_desc' => 'A sample vendor store for testing purposes',
            'status' => 'approved',
        ]);

        // Create Rider User
        $riderUser = User::create([
            'name' => 'Rider User',
            'email' => 'rider@example.com',
            'password' => Hash::make('password'),
            'role' => 'rider',
        ]);

        // Create Rider Profile
        Rider::create([
            'user_id' => $riderUser->id,
            'phone' => '0987654321',
            'status' => 'approved',
        ]);

        // Create Customer User
        User::create([
            'name' => 'Customer User',
            'email' => 'customer@example.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);

        // Create Categories
        $categories = [
            ['name' => 'Appetizers', 'slug' => 'appetizers'],
            ['name' => 'Main Courses', 'slug' => 'main-courses'],
            ['name' => 'Desserts', 'slug' => 'desserts'],
            ['name' => 'Beverages', 'slug' => 'beverages'],
            ['name' => 'Snacks', 'slug' => 'snacks'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Create Sample Products
        $products = [
            [
                'name' => 'Chicken Wings',
                'description' => 'Crispy fried chicken wings with buffalo sauce',
                'price' => 15.99,
                'stock' => 50,
                'category_id' => 1,
                'vendor_id' => 1,
                'status' => 'active',
            ],
            [
                'name' => 'Grilled Chicken Burger',
                'description' => 'Juicy grilled chicken burger with lettuce and tomato',
                'price' => 12.99,
                'stock' => 100,
                'category_id' => 2,
                'vendor_id' => 1,
                'status' => 'active',
            ],
            [
                'name' => 'Chocolate Cake',
                'description' => 'Rich chocolate cake with vanilla frosting',
                'price' => 8.99,
                'stock' => 30,
                'category_id' => 3,
                'vendor_id' => 1,
                'status' => 'active',
            ],
            [
                'name' => 'Coca Cola',
                'description' => 'Refreshing carbonated soft drink',
                'price' => 2.99,
                'stock' => 200,
                'category_id' => 4,
                'vendor_id' => 1,
                'status' => 'active',
            ],
            [
                'name' => 'French Fries',
                'description' => 'Golden crispy french fries with sea salt',
                'price' => 5.99,
                'stock' => 80,
                'category_id' => 5,
                'vendor_id' => 1,
                'status' => 'active',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        // Create Settings
        Setting::create([
            'site_name' => 'FoodieHub',
            'contact_email' => 'support@foodiehub.com',
            'phone' => '123-456-7890',
            'logo' => null,
        ]);
    }
}
