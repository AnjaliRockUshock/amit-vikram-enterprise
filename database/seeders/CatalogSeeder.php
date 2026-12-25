<?php

namespace Database\Seeders;

use App\Models\GalleryItem;
use App\Models\PortfolioItem;
use App\Models\Product;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'sku' => 'AVE-VL-01',
                'name' => 'Flanged Ball Valve, Yellow',
                'category' => 'Valves',
                'description' => 'Cast flanged ball valve with a yellow body and a black lever handle. Ask for the bore size you need.',
                'price' => 0,
                'unit' => 'piece',
                'image' => '/media/products/valve-yellow.jpg',
                'featured' => true,
                'in_stock' => true,
                'sort_order' => 1,
            ],
            [
                'sku' => 'AVE-VL-02',
                'name' => 'Flanged Ball Valve, Blue',
                'category' => 'Valves',
                'description' => 'Blue flanged ball valve with a red lever handle, for water and process lines.',
                'price' => 0,
                'unit' => 'piece',
                'image' => '/media/products/valve-blue.jpg',
                'featured' => false,
                'in_stock' => true,
                'sort_order' => 2,
            ],
            [
                'sku' => 'AVE-VL-03',
                'name' => 'Flanged Ball Valve, Grey',
                'category' => 'Valves',
                'description' => 'Grey flanged ball valve with a red handle. Flanges drilled for a standard pipe joint.',
                'price' => 0,
                'unit' => 'piece',
                'image' => '/media/products/valve-grey.jpg',
                'featured' => true,
                'in_stock' => true,
                'sort_order' => 3,
            ],
            [
                'sku' => 'AVE-VL-04',
                'name' => 'Stainless Flanged Ball Valve',
                'category' => 'Valves',
                'description' => 'Stainless steel flanged ball valve with a lever handle, for lines that need a cleaner finish.',
                'price' => 0,
                'unit' => 'piece',
                'image' => '/media/products/valve-ss.jpg',
                'featured' => false,
                'in_stock' => true,
                'sort_order' => 4,
            ],
            [
                'sku' => 'AVE-FT-05',
                'name' => 'Carbon Steel Pipe Fittings',
                'category' => 'Fittings',
                'description' => 'Black elbows, tees, reducers and end caps for fabricated pipe runs.',
                'price' => 0,
                'unit' => 'piece',
                'image' => '/media/products/fittings-cs.jpg',
                'featured' => true,
                'in_stock' => true,
                'sort_order' => 5,
            ],
            [
                'sku' => 'AVE-FT-06',
                'name' => 'Stainless Steel Pipe Fittings',
                'category' => 'Fittings',
                'description' => 'Elbows, tees, unions, nipples and sockets in stainless steel.',
                'price' => 0,
                'unit' => 'piece',
                'image' => '/media/products/fittings-ss.jpg',
                'featured' => false,
                'in_stock' => true,
                'sort_order' => 6,
            ],
            [
                'sku' => 'AVE-PP-07',
                'name' => 'Stainless Steel Pipes',
                'category' => 'Pipes',
                'description' => 'Round stainless tubes in a range of diameters. Cut to length at the counter.',
                'price' => 0,
                'unit' => 'length',
                'image' => '/media/products/pipe-ss.jpg',
                'featured' => false,
                'in_stock' => true,
                'sort_order' => 7,
            ],
            [
                'sku' => 'AVE-PP-08',
                'name' => 'MS Pipes',
                'category' => 'Pipes',
                'description' => 'Mild steel pipe stacked for site loads. Tell us the diameter and the length.',
                'price' => 0,
                'unit' => 'length',
                'image' => '/media/products/pipe-ms.jpg',
                'featured' => true,
                'in_stock' => true,
                'sort_order' => 8,
            ],
            [
                'sku' => 'AVE-CP-09',
                'name' => 'CPVC Pipes and Fittings',
                'category' => 'CPVC',
                'description' => 'CPVC pipe, elbows, tees, valves and solvent cement for hot and cold water lines.',
                'price' => 0,
                'unit' => 'set',
                'image' => '/media/products/cpvc.jpg',
                'featured' => true,
                'in_stock' => true,
                'sort_order' => 9,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(['sku' => $product['sku']], $product);
        }

        Product::whereNotIn('sku', array_column($products, 'sku'))->delete();

        $gallery = [
            [
                'title' => 'The shop',
                'caption' => 'Entrance at Asian Trade Centre, GIDC, Ankleshwar.',
                'category' => 'Shop',
                'image' => '/media/gallery/shop-door.jpg',
                'sort_order' => 1,
            ],
            [
                'title' => 'The office',
                'caption' => 'Counter desk inside the shop.',
                'category' => 'Office',
                'image' => '/media/gallery/office.jpg',
                'sort_order' => 2,
            ],
            [
                'title' => 'At the desk',
                'caption' => 'Orders and enquiries from the office.',
                'category' => 'Office',
                'image' => '/media/gallery/desk.jpg',
                'sort_order' => 3,
            ],
            [
                'title' => 'Rudra Valves',
                'caption' => 'Authorised dealer for Rudra industrial valves. Valid to 31 March 2026.',
                'category' => 'Certificates',
                'image' => '/media/gallery/cert-rudra.jpg',
                'sort_order' => 4,
            ],
            [
                'title' => 'Universal valves',
                'caption' => 'Enlisted sub-vendor for Universal industrial valves.',
                'category' => 'Certificates',
                'image' => '/media/gallery/cert-universal.jpg',
                'sort_order' => 5,
            ],
            [
                'title' => 'OSKO Valves',
                'caption' => 'Authorised OSKO Valves dealer for Bharuch.',
                'category' => 'Certificates',
                'image' => '/media/gallery/cert-osko.jpg',
                'sort_order' => 6,
            ],
        ];

        foreach ($gallery as $item) {
            GalleryItem::updateOrCreate(['title' => $item['title']], $item);
        }

        GalleryItem::whereNotIn('title', array_column($gallery, 'title'))->delete();

        $portfolio = [
            [
                'title' => 'Pipe rack on the plant',
                'summary' => 'Process pipe carried along the building, with drums stacked at the base.',
                'category' => 'Plant',
                'place' => 'Site',
                'year_label' => 'Plant work',
                'image' => '/media/portfolio/pipe-rack.jpg',
                'image_fit' => 'contain',
                'sort_order' => 1,
            ],
            [
                'title' => 'Checking a flanged line',
                'summary' => 'A crew on the plant floor at a large flanged valve and the pipe beside it.',
                'category' => 'Plant',
                'place' => 'Site',
                'year_label' => 'Plant work',
                'image' => '/media/portfolio/plant-floor.jpg',
                'image_fit' => 'contain',
                'sort_order' => 2,
            ],
            [
                'title' => 'Pipe and vessels in the shed',
                'summary' => 'Overhead pipe, vessels and drums inside the plant shed.',
                'category' => 'Plant',
                'place' => 'Site',
                'year_label' => 'Plant work',
                'image' => '/media/portfolio/plant-shed.jpg',
                'image_fit' => 'contain',
                'sort_order' => 3,
            ],
            [
                'title' => 'Process tanks and lines',
                'summary' => 'Stainless tanks, gauges and instrument lines on a process unit.',
                'category' => 'Process',
                'place' => 'Plant',
                'year_label' => 'Process unit',
                'image' => '/media/portfolio/process-tanks.webp',
                'image_fit' => 'contain',
                'sort_order' => 4,
            ],
            [
                'title' => 'Stainless process hall',
                'summary' => 'A row of stainless vessels and pipe in a process hall.',
                'category' => 'Process',
                'place' => 'Plant',
                'year_label' => 'Process unit',
                'image' => '/media/portfolio/stainless-hall.png',
                'image_fit' => 'contain',
                'sort_order' => 5,
            ],
        ];

        foreach ($portfolio as $item) {
            PortfolioItem::updateOrCreate(['title' => $item['title']], $item);
        }

        PortfolioItem::whereNotIn('title', array_column($portfolio, 'title'))->delete();
    }
}
