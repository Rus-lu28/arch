<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategoriesAndBrandsSeeder extends Seeder
{
    public function run(): void
    {
        // Insert categories
        $categories = [
            ['name' => 'Fire Protection', 'slug' => 'fire-protection', 'has_brands' => true, 'order' => 1],
            ['name' => 'Mechanical', 'slug' => 'mechanical', 'has_brands' => true, 'order' => 2],
            ['name' => 'Electrical', 'slug' => 'electrical', 'has_brands' => true, 'order' => 3],
            ['name' => 'Auxilliary', 'slug' => 'auxilliary', 'has_brands' => false, 'order' => 4],
            ['name' => 'Material Handling & Special Product', 'slug' => 'material-handling-special-product', 'has_brands' => false, 'order' => 5],
        ];

        foreach ($categories as $category) {
            // Check if category already exists
            $exists = DB::table('categories')->where('slug', $category['slug'])->exists();
            if (!$exists) {
                DB::table('categories')->insert([
                    'name' => $category['name'],
                    'slug' => $category['slug'],
                    'has_brands' => $category['has_brands'],
                    'order' => $category['order'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // Get category IDs
        $fireProtection = DB::table('categories')->where('slug', 'fire-protection')->first();
        $mechanical = DB::table('categories')->where('slug', 'mechanical')->first();
        $electrical = DB::table('categories')->where('slug', 'electrical')->first();

        if (!$fireProtection || !$mechanical || !$electrical) {
            return;
        }

        // Insert Fire Protection Brands
        $fireBrands = ['Viking','HD Fire', 'Kidde', 'Buckeye', 'Lehavot', 'Nittan', 'Honeywell', 'Protectowire', 'Bristol', 'Eaton', 'Pentair', 'Ansul', 'Amerex', 'Tyco', 'Rotarex'];
        foreach ($fireBrands as $brandName) {
            $slug = Str::slug($brandName);

            // Check if brand exists
            $brand = DB::table('brands')->where('slug', $slug)->first();
            if (!$brand) {
                DB::table('brands')->insert([
                    'name' => $brandName,
                    'slug' => $slug,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // Insert Mechanical Brands
        $mechBrands = ['Carrier', 'Trane', 'Daikin', 'Mitsubishi', 'Johnson Controls'];
        foreach ($mechBrands as $brandName) {
            $slug = Str::slug($brandName);

            $brand = DB::table('brands')->where('slug', $slug)->first();
            if (!$brand) {
                DB::table('brands')->insert([
                    'name' => $brandName,
                    'slug' => $slug,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // Insert Electrical Brands
        $elecBrands = ['Schneider Electric', 'ABB', 'Siemens', 'Eaton', 'Legrand'];
        foreach ($elecBrands as $brandName) {
            $slug = Str::slug($brandName);

            $brand = DB::table('brands')->where('slug', $slug)->first();
            if (!$brand) {
                DB::table('brands')->insert([
                    'name' => $brandName,
                    'slug' => $slug,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
