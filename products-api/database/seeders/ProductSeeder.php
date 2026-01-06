<?php

namespace Database\Seeders;

use App\Models\Product;
use Faker\Factory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // // Create some sample products for testing using faker library
        // foreach (range(1, 10) as $index) {
        //     Product::create([
        //         "name" => Factory::create()->words(2, true), // 2 random words
        //         "price" => Factory::create()->randomFloat(2, 50, 5000), // min 10, max 1000, 2 decimal places
        //         "quantity" => Factory::create()->numberBetween(1, 100),
        //         "is_active" => Factory::create()->boolean(80), // 80% chance of being true
        //     ]);
        // }

        $products = [
            [
                'name' => 'Dell Inspiron 14 Laptop',
                'category' => 'Electronics',
                'description' => 'High performance laptop suitable for office and personal use.',
                'image_url' => 'https://images.unsplash.com/photo-1593642532973-d31b6557fa68?q=80&w=580&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
                'price' => 55000,
                'quantity' => 15,
                'is_active' => true,
            ],
            [
                'name' => 'Huawei P Android Smartphone',
                'category' => 'Electronics',
                'description' => 'Android smartphone with long battery life and fast performance.',
                'image_url' => 'https://images.unsplash.com/photo-1595941069915-4ebc5197c14a?q=80&w=580&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
                'price' => 22000,
                'quantity' => 30,
                'is_active' => true,
            ],
            [
                'name' => 'Studio Headphones Pro',
                'category' => 'Electronics',
                'description' => 'High-fidelity active noise cancelling headphones with 30-hour battery life.',
                'image_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuD-2Hbks9ra64UVQ398-zSGt7AaQ9tOxH0JyGAxM5LaKK-0X7_y4sFrx5bAOo6ugodK7UvJyehFywkuHoN9TDVuGUMbEE-0zGTGRR9gSU-dnNyIY6CFSJg3zkYmLaqyf7d-joE_AJpWPH46dUiz51xQrFlcLG1pfMNLFXoKieZ7Heb585EGzEFW1L-Fxh74E-QAeuogkJucvt9XIKnXYR_HRSLbeCAkpApj76AssfYlq7QHvwnLm9QXF0d7FMAkD972__69FhflFl4X',
                'price' => 3500,
                'quantity' => 50,
                'is_active' => true,
            ],
            [
                'name' => 'Ergonomic Office Chair',
                'category' => 'Furniture',
                'description' => 'Adjustable lumbar support with breathable mesh back and padded armrests for all-day comfort.',
                'image_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuC1d2ylFODpYgOLJrSn7UI8zZviA9FzRejh7gUnVlIiJr4Yv8Wtd6luCEG4UqqNVXpBECuunY7W5rHamIB2P2nXQCGjy14aLN1zVfrLRVL-mb1GlAO7D8_14GbFAGHBHsA8TpiviJHLsiC_m65hb1_TnLDoSXx1jF6y03bCS6X00X7cxQoHl6GBQxHE7UHELWcztDTRkd5s2DLrQBDFPNh7l4rd_RWNnqTABz2miqloBo2epOSEuHSNFSqQeUzuCqy97oxqhfiPTVs_',
                'price' => 7800,
                'quantity' => 20,
                'is_active' => true,
            ],
            [
                'name' => 'Milton Stainless Steel Water Bottle',
                'category' => 'Daily Use',
                'description' => 'Reusable stainless steel water bottle for everyday use.',
                'image_url' => 'https://via.placeholder.com/300x200?text=Water+Bottle',
                'price' => 599,
                'quantity' => 100,
                'is_active' => true,
            ],
            [
                'name' => 'Skybags Brat Standard 2 Compartment Backpack',
                'category' => 'Accessories',
                'description' => 'Durable backpack with multiple compartments for organization.',
                'image_url' => 'https://images.unsplash.com/photo-1546938576-6e6a64f317cc?q=80&w=580&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
                'price' => 2500,
                'quantity' => 40,
                'is_active' => true,
            ],
            [
                'name' => 'Ceramic Vase Set',
                'category' => 'Home Decor',
                'description' => 'Set of 3 decorative ceramic vases in varying sizes and colors with matte finish.',
                'image_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCt3XPqgOMC0Olg85BPVJ7x3RKMwKkFwP_EGRUf33v4k6PHtqOIHGI54O5Ko-OngdvVZKlkANkFE_kcgnr6Z59DEdNh4xxq7AJTCGq_tudG0iBErFgSVQgs0DMuh3X1N34I0a_7H0GxrjTmsvD4MRQQFsangh5oEyiKPgMJr1RwH3dGM6bSHQO_9An_7zhIq-VjUS5azZ1JKWk_OPZkHmPr5oKwkdg0yGUXP4CAGiRmQHSkZaaoNIZzagN9z5i9zpr0xZW6MrJdjogT',
                'price' => 3200,
                'quantity' => 25,
                'is_active' => true,
            ],
            [
                'name' => 'Mechanical Keyboard',
                'category' => 'Electronics',
                'description' => 'RGB backlit mechanical keyboard with hot-swappable switches and aluminum frame.',
                'image_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAtaLlUjurY6-mUXf2RKXp2RWvgplzTP2rECkMjgAGWC7gU-qh7V9opaVH4LAHDYdRg6aiCAwF2__1mq4CZrye5A21OoYwo_cFOQv25N0iO3ydqqrJWkPNZhbJMofjdrubLaRahaUn2zJolFU3PSsef8pCSGf3xF1A4uWxCRF_vbPi4wHyAyIagbX1tNMUbeMEjkOBUkr6oqQrqHc9nUoRQmEGUTd-yhcfQo15bp4wGVkGW_GMvLgmIGl2SILtsxWXziJa2u0LZ0Xuy',
                'price' => 1200,
                'quantity' => 60,
                'is_active' => true,
            ],
            [
                'name' => 'Nordic Desk Lamp',
                'category' => 'Lighting',
                'description' => 'Minimalist Nordic-style wooden base desk lamp with adjustable arm and warm LED lighting suitable for reading.',
                'image_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCPCtaKWnWO3fLc0-bNM9DLHU6jtyaeuJ3me_OjIyiGwnML2Af5qavB7Q-P5Cv6gwwZPQmrX71KZZ5X3mX2kcVbw3SBbpNXM7qRIRzp7HitT32aCM2HvRez4gucGlK1LRY7l86Sj8mRbW5iMhfSvnNY8_gvdeEB9hwhsnv7XVrrifVegoWNcNH_PZevU-n5egP4cJY3ZZNMxaT1AVohywpsZJ_pa83AJoF2Bd7pmQDSXbjnyRe4FeM6an6axAziOSyXxDqqYtS0yjSP',
                'price' => 4500,
                'quantity' => 35,
                'is_active' => true,
            ],
            [
                'name' => 'Smart Watch Series 5',
                'category' => 'Wearables',
                'description' => 'Advanced fitness tracking, ECG app, and always-on Retina display.',
                'image_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAqxMMIGmTaPtQ6j2Ge1pCErhrqqDmQ-uDgz4kOSOxfB3rFjJs67UhPCkQ7Ld2ezuhuRBunWGblLTrj8sXLXhAweqhL0hWOX3590zrgRFpk1pP6YoVzQFXaZ11AszqRteNIYc3SyoGP894ukRNiq_U1QJN5geZ3Ea4WLh6lJmn0oFAv7kBMSDR3kKOeyrBriQNFLRvipH7pGKJCTSBTG_-WB9cYBrgk_3xIK6x_YajS9FnTMmauISBFx3uMlumKDkwVjN6GEclGlrPS',
                'price' => 15000,
                'quantity' => 22,
                'is_active' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
