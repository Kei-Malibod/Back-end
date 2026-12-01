<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $seller = User::firstOrCreate(
            ['email' => 'demo-seller@example.test'],
            ['name' => 'Demo Seller', 'password' => Hash::make(Str::random(48)), 'role' => 'seller']
        );
        $shop = Shop::firstOrCreate(
            ['slug' => 'nook-and-nest-demo'],
            ['owner_id' => $seller->id, 'name' => 'A4 Express Demo', 'description' => 'Everyday finds, a universe of choices.']
        );
        $shop->update(['name' => 'A4 Express Demo', 'description' => 'Everyday finds, a universe of choices.']);

        // Photos and illustrations are bundled in the React public/products folder.
        $items = [
            ['Everyday Backpack', 'Accessories', 899, 18, 'A lightweight backpack for school and everyday use.', 'backpack.jpg'],
            ['Wireless Mouse', 'Electronics', 499, 25, 'A compact wireless mouse for study and work.', 'mouse.jpg'],
            ['Classic Notebook', 'Stationery', 99, 50, 'A lined notebook for notes, ideas, and plans.', 'notebook.jpg'],
            ['Insulated Bottle', 'Lifestyle', 349, 20, 'A reusable bottle for water and other cold drinks.', 'bottle.jpg'],
            ['USB-C Hub', 'Electronics', 799, 12, 'A compact hub for connecting everyday devices.', 'hub.svg'],
            ['Desk Organizer', 'Accessories', 259, 16, 'Keep stationery and small desk items organized.', 'organizer.svg'],
            ['Wireless Headphones', 'Electronics', 1299, 14, 'Comfortable audio for music, calls, and focused afternoons.', 'headphones.jpg'],
            ['Compact Camera', 'Electronics', 3899, 8, 'Capture the small moments and big adventures alike.', 'camera.jpg'],
            ['Warm Desk Lamp', 'Lifestyle', 699, 19, 'A gentle glow for a calmer work or study space.', 'lamp.jpg'],
            ['Everyday Sneakers', 'Fashion', 1399, 22, 'Comfortable style made for wherever the day takes you.', 'sneakers.jpg'],
            ['Minimalist Watch', 'Fashion', 1199, 11, 'A clean and timeless addition to your daily routine.', 'watch.jpg'],
            ['Mechanical Keyboard', 'Electronics', 1799, 10, 'Tactile typing for work, gaming, and everything between.', 'keyboard.jpg'],
        ];

        foreach ($items as [$name, $categoryName, $price, $stock, $description, $image]) {
            $category = Category::firstOrCreate(['name' => $categoryName]);
            $slug = 'demo-'.Str::slug($name);
            $product = Product::updateOrCreate(
                ['slug' => $slug],
                [
                    'shop_id' => $shop->id,
                    'category_id' => $category->id,
                    'name' => $name,
                    'description' => $description,
                    'price' => $price,
                    'stock' => $stock,
                    'image' => '/products/'.$image,
                    'status' => 'active',
                ]
            );
            $variant = $product->variants()->firstOrCreate(
                ['sku' => strtoupper(str_replace('-', '_', $slug))],
                ['name' => 'Standard', 'price' => $price, 'is_active' => true]
            );
            $variant->inventory()->firstOrCreate([], ['quantity' => $stock]);
        }
    }
}
