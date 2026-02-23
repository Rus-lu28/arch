<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;

class FireProtectionController extends Controller
{
    public function index()
    {
        // Get all fire protection brands from database
        $brands = [
            'Viking' => 'viking.png',
            'HD Fire' => 'HD-fire.png',
            'Kidde' => 'kidde.png',
            'Buckeye' => 'BUCKEYYYEE.png',
            'Lehavot' => 'lehavot.png',
            'Nittan' => 'nittan.png',
            'Honeywell' => 'honeywell.png',
            'Protectowire' => 'protectowire.png',
            'Bristol' => 'bristol.png',
            'Eaton' => 'eaton.png',
            'Pentair' => 'pentair.png',
            'Ansul' => 'ansul.png',
            'Amerex' => 'amerex.png',
            'Tyco' => 'tyco.png',
            'Rotarex' => 'rotarex.png'
        ];

        // Get database brands
        $dbBrands = Brand::whereIn('name', array_keys($brands))
            ->where('is_active', true)
            ->get()
            ->keyBy('name');

        // Get all fire protection products grouped by brand
        $productsByBrand = [];

        foreach ($dbBrands as $brandName => $brand) {
            $products = Post::with(['brand', 'category'])
                ->where('brand_id', $brand->id)
                ->where('is_published', true)
                ->whereNotNull('product_name')
                ->orderBy('created_at', 'desc')
                ->get();

            // Group products by tags (for categories in modals)
            $groupedProducts = [];
            foreach ($products as $product) {
                $category = $this->extractCategoryFromProduct($product);
                if (!isset($groupedProducts[$category])) {
                    $groupedProducts[$category] = [];
                }
                $groupedProducts[$category][] = $product;
            }

            $productsByBrand[$brandName] = [
                'brand' => $brand,
                'products' => $products,
                'grouped_products' => $groupedProducts,
                'image' => $brands[$brandName] ?? 'default-brand.png'
            ];
        }

        return view('posts.fire-protection', compact('dbBrands', 'productsByBrand', 'brands'));
    }

    private function extractCategoryFromProduct($product)
    {
        // Try to extract category from tags first
        if ($product->tags) {
            $tags = explode(',', $product->tags);
            $mainTag = trim($tags[0]);

            // Map common tags to your categories
            $categoryMap = [
                'control' => 'Control Units',
                'extinguisher' => 'Extinguishers',
                'suppression' => 'Suppression',
                'notification' => 'Notification',
                //HD
                'alarm' => 'Alarm Valve',
                'sprinkler' => 'Flexible Sprinkler Drops',
                'nozzle' => 'Water Spray Nozzle',
                'system' => 'Custom Engineered Systems',
                'equipment' => 'Foam Equipment & Device',
                'Proportioning' => 'Foam Proportioning Systems',
                'valve' => 'Deluge Valves & Systems',
                'foam' => 'Foam Concentrates',
                'pre-action' => 'Pre Action Fire Protection',
                'sprinklers' => 'Sprinklers & Accessories',
                //kidde
                'detection' => 'Fire Detection System',
                'clean-agent' => 'Clean Agent Suppression',
                'room-integrity' => 'Room Integrity Test',
                'water-suppression' => 'Water Suppression System',
                //pentair
                'end-suction' => 'End Suction Pumps',
                'in-line' => 'In-Line Pumps',
                'split-case' => 'Split Case Pumps',


            ];

            foreach ($categoryMap as $tag => $category) {
                if (stripos($mainTag, $tag) !== false) {
                    return $category;
                }
            }

            return ucfirst($mainTag);
        }

        // Fallback: check product name
        $name = strtolower($product->product_name ?: $product->title);

        if (str_contains($name, 'control')) return 'Control Units';
        if (str_contains($name, 'detect')) return 'Detection';
        if (str_contains($name, 'extinguisher')) return 'Extinguishers';
        if (str_contains($name, 'suppress')) return 'Suppression';
        if (str_contains($name, 'alarm')) return 'Notification';
        if (str_contains($name, 'valve')) return 'Alarm Valve';
        if (str_contains($name, 'sprinkler')) return 'Flexible Sprinkler Drops';
        if (str_contains($name, 'nozzle')) return 'Water Spray Nozzle';
        if (str_contains($name, 'system')) return 'Product & Engineered Systems';

        return 'General';
    }
}
