<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [];
        foreach (['running' => 'Running', 'cycling' => 'Cycling', 'swimming' => 'Swimming'] as $slug => $name) {
            $categories[$slug] = Category::updateOrCreate(['slug' => $slug], ['name' => $name]);
        }

        $products = [
            ['category' => 'running', 'name' => 'Adizero Evo SL', 'description' => 'Lightweight running shoes designed for speed, comfort, and everyday training. Experience a smooth and responsive ride with every step.', 'price' => 2250000, 'image' => 'img/adizero.jpg', 'image_alt' => 'Carbon Running Shoes', 'image_class' => null, 'image_remote' => null, 'lazy_load' => false, 'featured_order' => 1],
            ['category' => 'running', 'name' => 'fēnix 9', 'description' => 'A premium multisport smartwatch designed to track your activities and support your fitness journey. Stay connected with your performance wherever you go.', 'price' => 18790000, 'image' => 'img/garmin.jpg', 'image_alt' => 'Running Smartwatch', 'image_class' => null, 'image_remote' => null, 'lazy_load' => false, 'featured_order' => 4],
            ['category' => 'running', 'name' => 'ASICS Metaspeed Sky Tokyo', 'description' => 'Designed for energetic runs, these lightweight shoes deliver responsive cushioning and a bouncy ride. Perfect for daily training and runners seeking extra comfort.', 'price' => 4299000, 'image' => 'img/metaspeed.jpeg', 'image_alt' => 'Running Smartwatch', 'image_class' => null, 'image_remote' => null, 'lazy_load' => false, 'featured_order' => 7],
            ['category' => 'running', 'name' => 'Puma Deviate Nitro Elite 4', 'description' => 'Engineered for race-day performance, these lightweight running shoes combine responsive cushioning and advanced running technology to help you chase faster times.', 'price' => 3009000, 'image' => 'img/puma.jpg', 'image_alt' => 'Running Smartwatch', 'image_class' => null, 'image_remote' => null, 'lazy_load' => false, 'featured_order' => null],
            ['category' => 'running', 'name' => 'ASICS Novablast 5', 'description' => 'Designed for energetic runs, these lightweight shoes deliver responsive cushioning and a bouncy ride. Perfect for daily training and runners seeking extra comfort.', 'price' => 5200000, 'image' => 'img/asicsnova.jpg', 'image_alt' => 'ASICS Novablast 5', 'image_class' => 'img-low', 'image_remote' => null, 'lazy_load' => false, 'featured_order' => null],
            ['category' => 'cycling', 'name' => 'Black Road Bike', 'description' => 'A sleek road bike designed for smooth rides and efficient performance. Perfect for daily cycling, fitness training, and long-distance adventures.', 'price' => 8000000, 'image' => 'img/road-bike.jpg', 'image_alt' => 'Black Road Bike', 'image_class' => null, 'image_remote' => null, 'lazy_load' => true, 'featured_order' => 2],
            ['category' => 'cycling', 'name' => 'Triathlon Time Trial Bike', 'description' => 'Built for speed and aerodynamic efficiency, this time trial bike helps athletes push their limits and perform at their best during triathlon competitions.', 'price' => 50000000, 'image' => 'img/tri-bike.jpg', 'image_alt' => 'Triathlon Time Trial Bike', 'image_class' => null, 'image_remote' => null, 'lazy_load' => true, 'featured_order' => 5],
            ['category' => 'cycling', 'name' => 'White Cycling Helmet', 'description' => 'A lightweight cycling helmet designed to provide comfort and protection on every ride. Its sleek design and ventilation make it a great companion for everyday cycling.', 'price' => 2000000, 'image' => 'img/helmet-white.jpg', 'image_alt' => 'White Cycling Helmet', 'image_class' => null, 'image_remote' => null, 'lazy_load' => true, 'featured_order' => null],
            ['category' => 'cycling', 'name' => 'Black Road Cycling Helmet', 'description' => 'Stay protected and comfortable with this sleek road cycling helmet. Designed with ventilation openings to help keep you cool during long rides and intense training sessions.', 'price' => 3000000, 'image' => 'img/helmet-black-bike.jpg', 'image_alt' => 'Black Road Cycling Helmet', 'image_class' => null, 'image_remote' => null, 'lazy_load' => true, 'featured_order' => null],
            ['category' => 'cycling', 'name' => 'Pink Cycling Jersey', 'description' => 'Designed for comfort and performance, this cycling jersey offers a lightweight feel and a comfortable fit. Ideal for daily rides, training sessions, and weekend adventures.', 'price' => 5000000, 'image' => 'img/jersey-pink.jpg', 'image_alt' => 'Pink Cycling Jersey', 'image_class' => null, 'image_remote' => null, 'lazy_load' => true, 'featured_order' => null],
            ['category' => 'swimming', 'name' => 'Arena Cobra Core Swipe Goggles', 'description' => 'High-performance swimming goggles featuring anti-fog technology and a comfortable fit. Built to provide clear vision during intense swimming sessions.', 'price' => 1195000, 'image' => 'img/products/arena-cobra-core-swipe.jpg', 'image_alt' => 'Arena Cobra Core Swipe Goggles', 'image_class' => null, 'image_remote' => 'https://www.swimoutlet.com/cdn/shop/files/8640715915432-aquasageblack.jpg?v=1785258243', 'lazy_load' => true, 'featured_order' => 3],
            ['category' => 'swimming', 'name' => 'Arena Air-Bold Swipe Goggles', 'description' => 'Comfortable triathlon goggles featuring Air Seals honeycomb technology and Swipe anti-fog lenses. Designed to deliver a secure fit and clear vision throughout your swim.', 'price' => 805000, 'image' => 'img/products/arena-air-bold-swipe.png', 'image_alt' => 'Arena Air-Bold Swipe Goggles', 'image_class' => null, 'image_remote' => 'https://cdn11.bigcommerce.com/s-xw5rh7060c/products/59424/images/450095/6035490_SSB62_TRANSPARENT__78712.1781639122.1280.1280.png?c=1', 'lazy_load' => true, 'featured_order' => null],
            ['category' => 'swimming', 'name' => 'Speedo Elastomeric Silicone Swim Cap', 'description' => 'Soft, durable silicone swim cap with a textured interior that helps keep hair in place.', 'price' => 330000, 'image' => 'img/products/speedo-silicone-swim-cap.jpg', 'image_alt' => 'Speedo Elastomeric Silicone Swim Cap', 'image_class' => null, 'image_remote' => 'https://www.swimoutlet.com/cdn/shop/files/8638895554728-indigoglow.jpg?v=1796126340', 'lazy_load' => true, 'featured_order' => 6],
            ['category' => 'swimming', 'name' => 'Speedo Biofuse 2.0 Goggles', 'description' => 'Fitness goggles with a soft unibody frame, cushioned seals and push-button fit adjustment.', 'price' => 699000, 'image' => 'img/products/speedo-biofuse-2-goggles.jpg', 'image_alt' => 'Speedo Biofuse 2.0 Goggles', 'image_class' => null, 'image_remote' => 'https://www.swimoutlet.com/cdn/shop/files/8653100351656-paleclovercobalt.jpg?v=1787243625', 'lazy_load' => true, 'featured_order' => null],
            ['category' => 'swimming', 'name' => 'Speedo Anti-Fog Spray', 'description' => 'Colorless, odorless spray that restores the anti-fog coating on swim goggles.', 'price' => 258000, 'image' => 'img/products/speedo-anti-fog-spray.jpg', 'image_alt' => 'Speedo Anti-Fog Spray', 'image_class' => null, 'image_remote' => 'https://www.swimoutlet.com/cdn/shop/files/8653903331496-2t.jpg?v=1762406926', 'lazy_load' => true, 'featured_order' => null],
        ];

        foreach ($products as $row) {
            $category = $categories[$row['category']];
            unset($row['category']);
            Product::updateOrCreate(
                ['name' => $row['name']],
                $row + ['category_id' => $category->id, 'stock' => 100]
            );
        }
    }
}
