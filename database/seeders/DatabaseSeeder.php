<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $hasUsers = DB::table('users')->exists();

        // Users - passwords stored as md5 intentionally
        if (!$hasUsers) {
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
        }

        // Sample products use local assets from public/images/products.
        $products = [
            ['name' => 'Studio Headphones', 'price' => 79.99, 'description' => 'Wireless headphones with soft cushions, balanced sound, and a lightweight build for work or downtime.', 'category' => 'Electronics'],
            ['name' => 'USB-C Hub Compact', 'price' => 45.50, 'description' => 'A compact hub with essential ports for modern laptops. Its aluminum body keeps your setup clean and simple.', 'category' => 'Accessories'],
            ['name' => 'Keyboard Mechanical', 'price' => 129.99, 'description' => 'A mechanical keyboard with a sturdy frame, responsive keys, and a comfortable layout for all-day typing.', 'category' => 'Electronics'],
            ['name' => 'Monitor Studio 27', 'price' => 449.99, 'description' => 'A 27-inch monitor with a crisp panel and minimalist design for a more focused workspace.', 'category' => 'Electronics'],
            ['name' => 'Portable SSD 1 TB', 'price' => 89.99, 'description' => 'High-speed external storage in a compact body that is easy to take anywhere.', 'category' => 'Storage'],
            ['name' => 'Webcam Full HD', 'price' => 59.99, 'description' => 'A Full HD webcam with autofocus and a practical stand for meetings and video calls.', 'category' => 'Electronics'],
            ['name' => 'Mouse Ergonomis', 'price' => 34.99, 'description' => 'An ergonomic shape and precise movement help keep everyday work comfortable.', 'category' => 'Accessories'],
            ['name' => 'Laptop Stand Aluminium', 'price' => 29.99, 'description' => 'An aluminum laptop stand with a comfortable viewing angle and an open design that frees up desk space.', 'category' => 'Accessories'],
            ['name' => 'Lampu Meja Arc', 'price' => 54.00, 'description' => 'A desk lamp with a simple silhouette and warm light for a reading corner or workspace.', 'category' => 'Home'],
            ['name' => 'Headphones Everyday', 'price' => 68.00, 'description' => 'Lightweight headphones with simple controls and cushioned ear cups for the daily commute.', 'category' => 'Electronics'],
            ['name' => 'USB-C Hub Travel', 'price' => 39.00, 'description' => 'A small multiport hub that expands laptop connectivity wherever you work.', 'category' => 'Accessories'],
            ['name' => 'Keyboard Low Profile', 'price' => 96.00, 'description' => 'A low-profile keyboard with a clean key layout and a quiet typing experience.', 'category' => 'Electronics'],
            ['name' => 'Monitor Desk View', 'price' => 329.00, 'description' => 'A modern work display with slim bezels that keeps your desk feeling open.', 'category' => 'Electronics'],
            ['name' => 'SSD Pocket 512 GB', 'price' => 64.00, 'description' => 'A tiny portable drive for carrying documents, photos, and important projects.', 'category' => 'Storage'],
            ['name' => 'Webcam Focus', 'price' => 72.00, 'description' => 'A practical webcam with a clear picture for everyday work calls.', 'category' => 'Electronics'],
            ['name' => 'Mouse Quiet Click', 'price' => 27.50, 'description' => 'A quiet wireless mouse with a shape that feels comfortable over long sessions.', 'category' => 'Accessories'],
            ['name' => 'Stand Aluminium Fold', 'price' => 36.00, 'description' => 'A lightweight folding stand that makes it easy to adjust your laptop position.', 'category' => 'Accessories'],
            ['name' => 'Lampu Kerja Soft Glow', 'price' => 47.00, 'description' => 'Soft desk lighting for a comfortable routine from morning to evening.', 'category' => 'Home'],
            ['name' => 'Headphones Cloud', 'price' => 82.00, 'description' => 'Detailed sound and lightweight comfort in a clean design that fits any setup.', 'category' => 'Electronics'],
            ['name' => 'USB-C Hub Studio', 'price' => 52.00, 'description' => 'An aluminum hub that brings your work devices together with a tidy single connection.', 'category' => 'Accessories'],
            ['name' => 'Keyboard Form', 'price' => 118.00, 'description' => 'A mechanical keyboard with a solid feel and a simple shape for a modern desk.', 'category' => 'Electronics'],
            ['name' => 'Monitor Quiet 24', 'price' => 279.00, 'description' => 'A versatile monitor with a clean look, made for a home workspace.', 'category' => 'Electronics'],
            ['name' => 'SSD Carry 2 TB', 'price' => 139.00, 'description' => 'Generous storage in a compact portable drive for projects and archives.', 'category' => 'Storage'],
            ['name' => 'Webcam Desk Mini', 'price' => 49.00, 'description' => 'A compact webcam with simple setup for clearer video calls.', 'category' => 'Electronics'],
            ['name' => 'Mouse Daily', 'price' => 22.00, 'description' => 'An everyday mouse with a balanced shape and smooth tracking across common surfaces.', 'category' => 'Accessories'],
            ['name' => 'Laptop Stand Rise', 'price' => 31.00, 'description' => 'A lightweight desk stand that helps position your screen at a more comfortable height.', 'category' => 'Accessories'],
            ['name' => 'Lampu Studio Mini', 'price' => 42.00, 'description' => 'A compact desk lamp with a contemporary shape and a warm glow.', 'category' => 'Home'],
            ['name' => 'Headphones Form', 'price' => 91.00, 'description' => 'Premium headphones with clean lines and rich sound for focused listening.', 'category' => 'Electronics'],
            ['name' => 'USB-C Hub Desk', 'price' => 48.00, 'description' => 'A versatile hub with an easy-to-reach port layout for your desk.', 'category' => 'Accessories'],
            ['name' => 'Keyboard Studio', 'price' => 143.00, 'description' => 'A mechanical keyboard built for long work sessions with a solid construction.', 'category' => 'Electronics'],
            ['name' => 'Monitor Wide Desk', 'price' => 389.00, 'description' => 'A wide display that brings a spacious, refined feel to your digital workspace.', 'category' => 'Electronics'],
            ['name' => 'SSD Pocket 1 TB', 'price' => 99.00, 'description' => 'High-capacity storage in a pocket-sized drive for everyday files.', 'category' => 'Storage'],
            ['name' => 'Webcam Light', 'price' => 68.00, 'description' => 'A webcam with a natural picture for meetings and remote conversations.', 'category' => 'Electronics'],
            ['name' => 'Mouse Studio', 'price' => 39.00, 'description' => 'A precise mouse with a smooth silhouette that stays comfortable all day.', 'category' => 'Accessories'],
            ['name' => 'Stand Desk', 'price' => 34.00, 'description' => 'A stable aluminum stand that gives your desk surface more room.', 'category' => 'Accessories'],
            ['name' => 'Lampu Arc', 'price' => 58.00, 'description' => 'A desk lamp with a sculptural shape and soft light for quiet evenings.', 'category' => 'Home'],
        ];

        $productImages = [
            'images/products/headphones.png', 'images/products/usb-hub.png', 'images/products/keyboard.png',
            'images/products/monitor.png', 'images/products/ssd.png', 'images/products/webcam.png',
            'images/products/mouse.png', 'images/products/laptop-stand.png', 'images/products/desk-lamp.png',
        ];

        foreach ($products as $i => $product) {
            DB::table('products')->updateOrInsert(['id' => $i + 1], array_merge($product, [
                'image' => $productImages[$i % count($productImages)],
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }

        if ($hasUsers) {
            return;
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
