<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Coupon;
use App\Models\DiningTable;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrNew(['email' => 'admin@restaurant.test']);
        $admin->forceFill(['name' => 'Admin', 'password' => Hash::make('password'), 'is_admin' => true])->save();

        foreach (['Starter', 'Main', 'Dessert', 'Beverage'] as $i => $name) {
            Category::updateOrCreate(['id' => $i + 1], ['name' => $name, 'sort' => $i]);
        }

        foreach (range(1, 10) as $n) {
            DiningTable::updateOrCreate(['id' => $n], ['name' => "Table $n"]);
        }

        Coupon::updateOrCreate(['code' => 'SAVE10'], ['type' => 'percent', 'value' => 10, 'active' => true]);
        Coupon::updateOrCreate(['code' => 'FOOD50'], ['type' => 'fixed', 'value' => 50, 'active' => true]);

        // [category_id, name, description, price, image]
        $menu = [
            [1, 'Chicken Corn Soup', '', 120.00, 'uploads/products/food_22058_50f988.jpg'],
            [1, 'Vegetable Spring Roll', '', 150.00, 'uploads/products/food_22059_94b0fb.jpg'],
            [1, 'Caesar Salad', '', 180.00, 'uploads/products/food_22060_708065.jpg'],
            [1, 'Fish Finger', '', 220.00, 'uploads/products/food_22061_afea43.jpg'],
            [1, 'Beef Samosa', '', 80.00, 'uploads/products/food_22062_2cc403.jpg'],
            [1, 'Tomato Soup', '', 110.00, 'uploads/products/food_22063_6672fa.jpg'],
            [2, 'Chicken Biryani', '', 280.00, 'uploads/products/food_22064_4406b2.jpg'],
            [2, 'Beef Kala Bhuna', '', 320.00, 'uploads/products/food_22065_c97a97.jpg'],
            [2, 'Grill Chicken', '', 350.00, 'uploads/products/food_22066_580fd9.jpg'],
            [2, 'Pasta Alfredo', '', 260.00, 'uploads/products/food_22067_625ebc.jpg'],
            [2, 'Chicken Fried Rice', '', 240.00, 'uploads/products/food_22068_04f820.jpg'],
            [2, 'Beef Burger', '', 220.00, 'uploads/products/food_22069_1cc298.jpg'],
            [2, 'Mutton Rezala', '', 380.00, 'uploads/products/food_22070_mutton.jpg'],
            [2, 'Rui Fish Fry', '', 300.00, 'uploads/products/food_22071_83589e.jpg'],
            [3, 'Chocolate Brownie', '', 150.00, 'uploads/products/food_22072_c12181.jpg'],
            [3, 'Vanilla Ice Cream', '', 120.00, 'uploads/products/food_22073_759480.jpg'],
            [3, 'Special Firni', '', 100.00, 'uploads/products/food_22074_1d9772.jpg'],
            [3, 'Black Forest Slice', '', 180.00, 'uploads/products/food_22075_96e8c4.jpg'],
            [4, 'Sweet Lassi', '', 90.00, 'uploads/products/food_22076_09aa3b.jpg'],
            [4, 'Cappuccino', '', 130.00, 'uploads/products/food_22077_92f56b.jpg'],
            [4, 'Mango Juice', '', 110.00, 'uploads/products/food_22078_2655ce.jpg'],
            [4, 'Soft Drink', '', 60.00, 'uploads/products/food_22079_faa847.jpg'],
            [4, 'Mineral Water', '', 30.00, 'uploads/products/food_22080_2404d5.jpg'],
            [4, 'Masala Tea', '', 50.00, 'uploads/products/food_22081_7bdc95.jpg'],
        ];

        foreach ($menu as [$category, $name, $description, $price, $image]) {
            Product::updateOrCreate(
                ['name' => $name],
                ['category_id' => $category, 'description' => $description ?: null, 'price' => $price, 'image' => $image, 'is_active' => true]
            );
        }
    }
}
