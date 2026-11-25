<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Users - passwords stored as md5 intentionally
        DB::table('users')->insert([
            [
                'id' => 1,
                'name' => 'Admin',
                'email' => 'admin@vulnshop.test',
                'password' => md5('admin123'),
                'is_admin' => true,
                'api_token' => 'admin-secret-token-123',
                'balance' => 10000.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'name' => 'Alice',
                'email' => 'alice@vulnshop.test',
                'password' => md5('password'),
                'is_admin' => false,
                'api_token' => 'alice-token-456',
                'balance' => 500.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'name' => 'Bob',
                'email' => 'bob@vulnshop.test',
                'password' => md5('123456'),
                'is_admin' => false,
                'api_token' => 'bob-token-789',
                'balance' => 250.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Products
        $products = [
            ['name' => 'Wireless Bluetooth Headphones', 'price' => 79.99, 'description' => 'Premium wireless headphones with active noise cancellation and 30-hour battery life. Crystal clear audio for music and calls.', 'category' => 'Electronics', 'image' => null],
            ['name' => 'USB-C Hub Adapter', 'price' => 45.50, 'description' => '7-in-1 USB-C hub with HDMI, USB 3.0, SD card reader, and 100W power delivery. Perfect for laptops and tablets.', 'category' => 'Accessories', 'image' => null],
            ['name' => 'Mechanical Keyboard', 'price' => 129.99, 'description' => 'RGB mechanical keyboard with Cherry MX Blue switches, full NKRO, and aluminum frame. Built for gaming and typing.', 'category' => 'Electronics', 'image' => null],
            ['name' => '27" 4K Monitor', 'price' => 449.99, 'description' => 'IPS 4K UHD monitor with 99% sRGB, HDR400, USB-C connectivity, and adjustable stand. Ideal for creative professionals.', 'category' => 'Electronics', 'image' => null],
            ['name' => 'Portable SSD 1TB', 'price' => 89.99, 'description' => 'Ultra-fast portable SSD with 1050MB/s read speed, USB 3.2 Gen 2, and shock-resistant design. Store and transfer files with ease.', 'category' => 'Storage', 'image' => null],
            ['name' => 'Webcam HD 1080p', 'price' => 59.99, 'description' => 'Full HD webcam with autofocus, dual microphones, and privacy cover. Perfect for video calls and streaming.', 'category' => 'Electronics', 'image' => null],
            ['name' => 'Gaming Mouse', 'price' => 34.99, 'description' => 'Ergonomic gaming mouse with 16000 DPI sensor, 7 programmable buttons, and RGB lighting. Precision for competitive gaming.', 'category' => 'Accessories', 'image' => null],
            ['name' => 'Laptop Stand', 'price' => 29.99, 'description' => 'Adjustable aluminum laptop stand with ventilated design. Improves posture and reduces neck strain. Compatible with all laptops.', 'category' => 'Accessories', 'image' => null],
            ['name' => 'LED Desk Lamp', 'price' => 24.99, 'description' => 'Smart LED desk lamp with 5 color modes, touch dimming, USB charging port, and memory function. Eye-care technology.', 'category' => 'Home', 'image' => null],
            ['name' => 'Phone Charger Cable', 'price' => 12.99, 'description' => 'Braided USB-C to USB-C fast charging cable, 6ft, 100W PD, compatible with all USB-C devices. Durable and reliable.', 'category' => 'Accessories', 'image' => null],
        ];

        foreach ($products as $i => $product) {
            DB::table('products')->insert(array_merge($product, [
                'id' => $i + 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }

        // Posts
        $posts = [
            ['title' => 'Welcome to VulnShop', 'body' => '<h2>Welcome!</h2><p>VulnShop is your one-stop shop for the latest tech products. Browse our collection of carefully curated electronics and accessories.</p><p>We offer fast shipping, great prices, and excellent customer support. Start shopping today!</p>', 'user_id' => 1],
            ['title' => 'Best Deals This Week', 'body' => '<p>Check out our amazing deals this week! Get up to <strong>50% off</strong> on selected items.</p><ul><li>Wireless Headphones - Now $59.99</li><li>USB-C Hub - Now $35.50</li><li>Gaming Mouse - Now $24.99</li></ul><p>Hurry, limited time only!</p>', 'user_id' => 2],
            ['title' => 'Product Review: Mechanical Keyboard', 'body' => '<p>I recently purchased the Mechanical Keyboard from VulnShop and I am absolutely thrilled with it!</p><p>The Cherry MX Blue switches provide excellent tactile feedback, and the RGB lighting is stunning. The aluminum frame feels premium and sturdy.</p><p><strong>Rating: 4.5/5</strong></p>', 'user_id' => 3],
            ['title' => 'Security Tips for Online Shopping', 'body' => '<p>Here are some tips to stay safe while shopping online:</p><ol><li>Always use strong, unique passwords</li><li>Enable two-factor authentication</li><li>Check for HTTPS before entering payment info</li><li>Be wary of phishing emails</li><li>Monitor your bank statements regularly</li></ol><p>Stay safe out there!</p>', 'user_id' => 1],
            ['title' => 'New Arrivals: Spring Collection', 'body' => '<p>We\'re excited to announce our new Spring collection!</p><p>New products include the latest 4K monitors, portable SSDs, and smart home accessories. Visit our products page to see the full lineup.</p><p>Free shipping on orders over $50!</p>', 'user_id' => 2],
        ];

        foreach ($posts as $i => $post) {
            DB::table('posts')->insert(array_merge($post, [
                'id' => $i + 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }

        // Comments (20 comments - some with XSS payloads)
        $comments = [
            ['post_id' => 1, 'user_id' => 2, 'body' => 'Great shop! Love the product selection.'],
            ['post_id' => 1, 'user_id' => 3, 'body' => 'Looking forward to more products!'],
            ['post_id' => 1, 'user_id' => 2, 'body' => 'The shipping was fast too. Highly recommended!'],
            ['post_id' => 1, 'user_id' => 3, 'body' => '<script>alert("XSS")</script>'],
            ['post_id' => 2, 'user_id' => 1, 'body' => 'Thanks for sharing the deals!'],
            ['post_id' => 2, 'user_id' => 3, 'body' => 'Just ordered the headphones. Great price!'],
            ['post_id' => 2, 'user_id' => 2, 'body' => '<img src=x onerror=alert("StoredXSS")>'],
            ['post_id' => 2, 'user_id' => 1, 'body' => 'More deals coming next week!'],
            ['post_id' => 3, 'user_id' => 1, 'body' => 'Thanks for the review! We appreciate your feedback.'],
            ['post_id' => 3, 'user_id' => 2, 'body' => 'I want to buy this keyboard too!'],
            ['post_id' => 3, 'user_id' => 3, 'body' => 'Cherry MX Blues are the best switches.'],
            ['post_id' => 3, 'user_id' => 2, 'body' => 'How is the typing experience?'],
            ['post_id' => 4, 'user_id' => 2, 'body' => 'Very helpful tips, thank you!'],
            ['post_id' => 4, 'user_id' => 3, 'body' => 'I always use a password manager.'],
            ['post_id' => 4, 'user_id' => 2, 'body' => 'Two-factor auth is a must these days.'],
            ['post_id' => 4, 'user_id' => 3, 'body' => '<svg onload=alert("XSS_SVG")>'],
            ['post_id' => 5, 'user_id' => 1, 'body' => 'Exciting new products incoming!'],
            ['post_id' => 5, 'user_id' => 3, 'body' => 'Can\'t wait to see the new monitors.'],
            ['post_id' => 5, 'user_id' => 2, 'body' => 'Free shipping is awesome!'],
            ['post_id' => 5, 'user_id' => 3, 'body' => '<a href="javascript:alert(\'XSS\')">Click me</a>'],
        ];

        foreach ($comments as $i => $comment) {
            DB::table('comments')->insert(array_merge($comment, [
                'id' => $i + 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }

        // Orders
        DB::table('orders')->insert([
            ['id' => 1, 'user_id' => 2, 'product_id' => 1, 'qty' => 1, 'total' => 79.99, 'status' => 'completed', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'user_id' => 2, 'product_id' => 3, 'qty' => 1, 'total' => 129.99, 'status' => 'pending', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'user_id' => 3, 'product_id' => 7, 'qty' => 2, 'total' => 69.98, 'status' => 'completed', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4, 'user_id' => 1, 'product_id' => 4, 'qty' => 1, 'total' => 449.99, 'status' => 'shipped', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5, 'user_id' => 3, 'product_id' => 10, 'qty' => 3, 'total' => 38.97, 'status' => 'pending', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Coupon
        DB::table('coupons')->insert([
            'id' => 1,
            'code' => 'HEMAT50',
            'discount' => 50,
            'used' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Uploads (sample files)
        DB::table('uploads')->insert([
            ['id' => 1, 'filename' => 'sample1.txt', 'path' => 'uploads/sample1.txt', 'user_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'filename' => 'sample2.jpg', 'path' => 'uploads/sample2.jpg', 'user_id' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'filename' => 'sample3.pdf', 'path' => 'uploads/sample3.pdf', 'user_id' => 3, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Logs
        DB::table('logs')->insert([
            ['level' => 'info', 'message' => 'Application started', 'created_at' => now()],
            ['level' => 'info', 'message' => 'Database seeded successfully', 'created_at' => now()],
            ['level' => 'warning', 'message' => 'Debug mode is enabled in production', 'created_at' => now()],
        ]);
    }
}
