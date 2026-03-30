<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Demo users
        User::factory()->create(['name' => 'Owner Alfaraj', 'email' => 'owner@nitrofuel.com', 'password' => Hash::make('password'), 'role' => 'Owner']);
        User::factory()->create(['name' => 'Admin User', 'email' => 'admin@nitrofuel.com', 'password' => Hash::make('password'), 'role' => 'Admin']);
        User::factory()->create(['name' => 'Test Customer', 'email' => 'customer@nitrofuel.com', 'password' => Hash::make('password'), 'role' => 'Customer']);

        // Categories
        $protein = Category::create(['name' => 'Protein & Gainers', 'slug' => 'protein-gainers']);
        $creatine = Category::create(['name' => 'Creatine & Strength', 'slug' => 'creatine-strength']);
        $preWorkout = Category::create(['name' => 'Pre-Workout & Energy', 'slug' => 'pre-workout-energy']);
        $vitamins = Category::create(['name' => 'Vitamins & Recovery', 'slug' => 'vitamins-recovery']);

        // Products
        Product::create([
            'category_id' => $protein->id,
            'name' => 'Premium Nitro Whey Isolate',
            'slug' => 'premium-nitro-whey',
            'description' => 'Ultra-pure whey isolate for elite muscle recovery. Premium gold-standard formulation.',
            'price' => 64.99, 'stock' => 100, 'is_featured' => true,
            'image' => '/images/products/whey.png'
        ]);

        Product::create([
            'category_id' => $creatine->id,
            'name' => 'Elite Micronized Creatine',
            'slug' => 'elite-micronized-creatine',
            'description' => 'Pharmaceutical grade creatine monohydrate for explosive power and strength.',
            'price' => 34.99, 'stock' => 150, 'is_featured' => true,
            'image' => '/images/products/creatine.png'
        ]);

        Product::create([
            'category_id' => $preWorkout->id,
            'name' => 'Voltage Xtreme Pre-Workout',
            'slug' => 'voltage-xtreme-pre',
            'description' => 'Unleash high-voltage energy and skin-tearing pumps. Not for the faint of heart.',
            'price' => 49.99, 'stock' => 90, 'is_featured' => true,
            'image' => '/images/products/preworkout.png'
        ]);

        Product::create([
            'category_id' => $vitamins->id,
            'name' => 'Core Daily Multivitamin',
            'slug' => 'core-daily-multi',
            'description' => 'Complete spectrum of essential vitamins and minerals for optimal health and performance.',
            'price' => 24.99, 'stock' => 200, 'is_featured' => true,
            'image' => '/images/products/multivitamin.png'
        ]);

        // Add some more diverse products with Unsplash as fallback
        Product::create([
            'category_id' => $protein->id,
            'name' => 'Mass Gainer Titan Edition',
            'slug' => 'mass-gainer-titan',
            'description' => 'High-calorie mass builder packed with 50g protein, complex carbs, and essential mass-building nutrients.',
            'price' => 75.50, 'stock' => 80, 'is_featured' => false,
            'image' => 'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
        ]);

        Product::create([
            'category_id' => $vitamins->id,
            'name' => 'Omega-3 Elite Fish Oil',
            'slug' => 'omega-3-elite',
            'description' => 'Supports heart health, joint flexibility, and brain function. High-potency EPA/DHA.',
            'price' => 22.99, 'stock' => 300, 'is_featured' => false,
            'image' => 'https://images.unsplash.com/photo-1584308666744-24d5e4a52097?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
        ]);
    }
}
