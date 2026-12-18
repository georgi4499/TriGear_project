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
            ['category' => 'running', 'name' => 'Adizero Evo SL', 'description' => 'Short product description, replace with TriGear product data.', 'price' => 2250000, 'image' => 'img/adizero.jpg', 'image_alt' => 'Carbon Running Shoes', 'image_class' => null, 'image_remote' => null, 'lazy_load' => false, 'featured_order' => 1],
            ['category' => 'running', 'name' => 'fēnix 9', 'description' => 'Short product description, replace with TriGear product data.', 'price' => 18790000, 'image' => 'img/garmin.jpg', 'image_alt' => 'Running Smartwatch', 'image_class' => null, 'image_remote' => null, 'lazy_load' => false, 'featured_order' => 4],
            ['category' => 'running', 'name' => 'ASICS Metaspeed Sky Tokyo', 'description' => 'Short product description, replace with TriGear product data.', 'price' => 4299000, 'image' => 'img/metaspeed.jpeg', 'image_alt' => 'Running Smartwatch', 'image_class' => null, 'image_remote' => null, 'lazy_load' => false, 'featured_order' => 7],
            ['category' => 'running', 'name' => 'Puma Deviate Nitro Elite 4', 'description' => 'Short product description, replace with TriGear product data.', 'price' => 3009000, 'image' => 'img/puma.jpg', 'image_alt' => 'Running Smartwatch', 'image_class' => null, 'image_remote' => null, 'lazy_load' => false, 'featured_order' => null],
            ['category' => 'running', 'name' => 'ASICS Novablast 5', 'description' => 'Short product description, replace with TriGear product data.', 'price' => 5200000, 'image' => 'img/asicsnova.jpg', 'image_alt' => 'ASICS Novablast 5', 'image_class' => 'img-low', 'image_remote' => null, 'lazy_load' => false, 'featured_order' => null],
            ['category' => 'cycling', 'name' => 'Black Road Bike', 'description' => 'Short product description, replace with TriGear product data.', 'price' => 8000000, 'image' => 'img/road-bike.jpg', 'image_alt' => 'Black Road Bike', 'image_class' => null, 'image_remote' => null, 'lazy_load' => true, 'featured_order' => 2],
            ['category' => 'cycling', 'name' => 'Triathlon Time Trial Bike', 'description' => 'Short product description, replace with TriGear product data.', 'price' => 50000000, 'image' => 'img/tri-bike.jpg', 'image_alt' => 'Triathlon Time Trial Bike', 'image_class' => null, 'image_remote' => null, 'lazy_load' => true, 'featured_order' => 5],
            ['category' => 'cycling', 'name' => 'White Cycling Helmet', 'description' => 'Short product description, replace with TriGear product data.', 'price' => 2000000, 'image' => 'img/helmet-white.jpg', 'image_alt' => 'White Cycling Helmet', 'image_class' => null, 'image_remote' => null, 'lazy_load' => true, 'featured_order' => null],
            ['category' => 'cycling', 'name' => 'Black Road Cycling Helmet', 'description' => 'Short product description, replace with TriGear product data.', 'price' => 3000000, 'image' => 'img/helmet-black-bike.jpg', 'image_alt' => 'Black Road Cycling Helmet', 'image_class' => null, 'image_remote' => null, 'lazy_load' => true, 'featured_order' => null],
            ['category' => 'cycling', 'name' => 'Pink Cycling Jersey', 'description' => 'Short product description, replace with TriGear product data.', 'price' => 5000000, 'image' => 'img/jersey-pink.jpg', 'image_alt' => 'Pink Cycling Jersey', 'image_class' => null, 'image_remote' => null, 'lazy_load' => true, 'featured_order' => null],
            ['category' => 'swimming', 'name' => 'Arena Cobra Core Swipe Goggles', 'description' => 'Competitive anti-fog mirrored goggles with Swipe technology that refreshes with a quick swipe.', 'price' => 1195000, 'image' => 'img/products/arena-cobra-core-swipe.jpg', 'image_alt' => 'Arena Cobra Core Swipe Goggles', 'image_class' => null, 'image_remote' => 'https://www.swimoutlet.com/cdn/shop/files/8640715915432-aquasageblack.jpg?v=1785258243', 'lazy_load' => true, 'featured_order' => 3],
            ['category' => 'swimming', 'name' => 'Arena Air-Bold Swipe Goggles', 'description' => 'Comfortable triathlon goggles with Air Seals honeycomb fit and clear swipe anti-fog lenses.', 'price' => 805000, 'image' => 'img/products/arena-air-bold-swipe.png', 'image_alt' => 'Arena Air-Bold Swipe Goggles', 'image_class' => null, 'image_remote' => 'https://cdn11.bigcommerce.com/s-xw5rh7060c/products/59424/images/450095/6035490_SSB62_TRANSPARENT__78712.1781639122.1280.1280.png?c=1', 'lazy_load' => true, 'featured_order' => null],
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
