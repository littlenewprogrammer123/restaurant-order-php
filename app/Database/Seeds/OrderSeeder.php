<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run()
    {
        // Seed orders
        $this->db->table('orders')->insertBatch([
            ['id' => 10, 'order_date' => '2025-10-01', 'status' => 'Completed'],
            ['id' => 11, 'order_date' => '2025-10-01', 'status' => 'Completed'],
            ['id' => 12, 'order_date' => '2025-10-01', 'status' => 'Completed'],
            ['id' => 13, 'order_date' => '2025-10-01', 'status' => 'Completed'],
            ['id' => 14, 'order_date' => '2025-10-01', 'status' => 'Completed'],
            ['id' => 15, 'order_date' => '2025-10-02', 'status' => 'Completed'],
            ['id' => 16, 'order_date' => '2025-10-03', 'status' => 'Completed'],
            ['id' => 17, 'order_date' => '2025-10-01', 'status' => 'Completed'],
            ['id' => 18, 'order_date' => '2025-10-05', 'status' => 'Completed'],
            ['id' => 19, 'order_date' => '2025-10-01', 'status' => 'Completed'],
            ['id' => 20, 'order_date' => '2025-10-01', 'status' => 'Completed'],
        ]);

        // Seed order_items
        $this->db->table('order_items')->insertBatch([
            // Order 10 (total: 9.25)
            ['id' => 1, 'order_id' => 10, 'item_id' => 2, 'size' => null,    'price' => 2.5000, 'qty' => 1, 'total' => 2.5000, 'status' => 'Completed'],
            ['id' => 2, 'order_id' => 10, 'item_id' => 3, 'size' => null,    'price' => 1.5000, 'qty' => 2, 'total' => 3.0000, 'status' => 'Completed'],
            ['id' => 3, 'order_id' => 10, 'item_id' => 1, 'size' => 'Small', 'price' => 3.7500, 'qty' => 1, 'total' => 3.7500, 'status' => 'Completed'],

            // Order 11 (total: 16.20 - split payment)
            ['id' => 4, 'order_id' => 11, 'item_id' => 6, 'size' => 'Large', 'price' => 3.6000, 'qty' => 2, 'total' => 7.2000, 'status' => 'Completed'],
            ['id' => 5, 'order_id' => 11, 'item_id' => 7, 'size' => null,    'price' => 2.5000, 'qty' => 1, 'total' => 2.5000, 'status' => 'Completed'],
            ['id' => 6, 'order_id' => 11, 'item_id' => 4, 'size' => null,    'price' => 1.5000, 'qty' => 2, 'total' => 3.0000, 'status' => 'Completed'],
            ['id' => 7, 'order_id' => 11, 'item_id' => 9, 'size' => null,    'price' => 1.5000, 'qty' => 1, 'total' => 1.5000, 'status' => 'Completed'],
            ['id' => 8, 'order_id' => 11, 'item_id' => 10, 'size' => null,   'price' => 2.0000, 'qty' => 1, 'total' => 2.0000, 'status' => 'Completed'],

            // Order 12 (total: 14.25)
            ['id' => 9,  'order_id' => 12, 'item_id' => 1, 'size' => 'Large', 'price' => 2.5000, 'qty' => 2, 'total' => 5.0000, 'status' => 'Completed'],
            ['id' => 10, 'order_id' => 12, 'item_id' => 3, 'size' => null,    'price' => 2.5000, 'qty' => 1, 'total' => 2.5000, 'status' => 'Completed'],
            ['id' => 11, 'order_id' => 12, 'item_id' => 8, 'size' => 'Small', 'price' => 3.7500, 'qty' => 1, 'total' => 3.7500, 'status' => 'Completed'],
            ['id' => 12, 'order_id' => 12, 'item_id' => 5, 'size' => null,    'price' => 1.0000, 'qty' => 3, 'total' => 3.0000, 'status' => 'Completed'],

            // Order 13 (total: 15.00)
            ['id' => 13, 'order_id' => 13, 'item_id' => 2,  'size' => null,    'price' => 3.0000, 'qty' => 2, 'total' => 6.0000, 'status' => 'Completed'],
            ['id' => 14, 'order_id' => 13, 'item_id' => 6,  'size' => 'Small', 'price' => 2.5000, 'qty' => 1, 'total' => 2.5000, 'status' => 'Completed'],
            ['id' => 15, 'order_id' => 13, 'item_id' => 9,  'size' => null,    'price' => 1.5000, 'qty' => 2, 'total' => 3.0000, 'status' => 'Completed'],
            ['id' => 16, 'order_id' => 13, 'item_id' => 10, 'size' => null,    'price' => 2.0000, 'qty' => 1, 'total' => 2.0000, 'status' => 'Completed'],
            ['id' => 17, 'order_id' => 13, 'item_id' => 4,  'size' => null,    'price' => 1.5000, 'qty' => 1, 'total' => 1.5000, 'status' => 'Completed'],

            // Order 14 (total: 24.50 - split payment)
            ['id' => 18, 'order_id' => 14, 'item_id' => 8, 'size' => 'Large', 'price' => 6.5000, 'qty' => 2, 'total' => 13.0000, 'status' => 'Completed'],
            ['id' => 19, 'order_id' => 14, 'item_id' => 1, 'size' => 'Small', 'price' => 1.5000, 'qty' => 2, 'total' => 3.0000,  'status' => 'Completed'],
            ['id' => 20, 'order_id' => 14, 'item_id' => 7, 'size' => null,    'price' => 2.5000, 'qty' => 1, 'total' => 2.5000,  'status' => 'Completed'],
            ['id' => 21, 'order_id' => 14, 'item_id' => 3, 'size' => null,    'price' => 2.5000, 'qty' => 2, 'total' => 5.0000,  'status' => 'Completed'],
            ['id' => 22, 'order_id' => 14, 'item_id' => 5, 'size' => null,    'price' => 1.0000, 'qty' => 1, 'total' => 1.0000,  'status' => 'Completed'],

            // Order 15 (total: 11.60 - refunded)
            ['id' => 23, 'order_id' => 15, 'item_id' => 6,  'size' => 'Large', 'price' => 3.6000, 'qty' => 1, 'total' => 3.6000, 'status' => 'Completed'],
            ['id' => 24, 'order_id' => 15, 'item_id' => 2,  'size' => null,    'price' => 3.0000, 'qty' => 1, 'total' => 3.0000, 'status' => 'Completed'],
            ['id' => 25, 'order_id' => 15, 'item_id' => 4,  'size' => null,    'price' => 1.5000, 'qty' => 2, 'total' => 3.0000, 'status' => 'Completed'],
            ['id' => 26, 'order_id' => 15, 'item_id' => 10, 'size' => null,    'price' => 2.0000, 'qty' => 1, 'total' => 2.0000, 'status' => 'Completed'],

            // Order 16 (total: 24.00 - split payment)
            ['id' => 27, 'order_id' => 16, 'item_id' => 1, 'size' => 'Large', 'price' => 2.5000, 'qty' => 3, 'total' => 7.5000, 'status' => 'Completed'],
            ['id' => 28, 'order_id' => 16, 'item_id' => 8, 'size' => 'Small', 'price' => 3.7500, 'qty' => 2, 'total' => 7.5000, 'status' => 'Completed'],
            ['id' => 29, 'order_id' => 16, 'item_id' => 9, 'size' => null,    'price' => 1.5000, 'qty' => 1, 'total' => 1.5000, 'status' => 'Completed'],
            ['id' => 30, 'order_id' => 16, 'item_id' => 7, 'size' => null,    'price' => 2.5000, 'qty' => 2, 'total' => 5.0000, 'status' => 'Completed'],
            ['id' => 31, 'order_id' => 16, 'item_id' => 3, 'size' => null,    'price' => 2.5000, 'qty' => 1, 'total' => 2.5000, 'status' => 'Completed'],

            // Order 17 (total: 16.50)
            ['id' => 32, 'order_id' => 17, 'item_id' => 6,  'size' => 'Small', 'price' => 2.5000, 'qty' => 2, 'total' => 5.0000, 'status' => 'Completed'],
            ['id' => 33, 'order_id' => 17, 'item_id' => 2,  'size' => null,    'price' => 3.0000, 'qty' => 1, 'total' => 3.0000, 'status' => 'Completed'],
            ['id' => 34, 'order_id' => 17, 'item_id' => 4,  'size' => null,    'price' => 1.5000, 'qty' => 3, 'total' => 4.5000, 'status' => 'Completed'],
            ['id' => 35, 'order_id' => 17, 'item_id' => 10, 'size' => null,    'price' => 2.0000, 'qty' => 2, 'total' => 4.0000, 'status' => 'Completed'],

            // Order 18 (total: 17.10 - split payment)
            ['id' => 36, 'order_id' => 18, 'item_id' => 8, 'size' => 'Large', 'price' => 6.5000, 'qty' => 1, 'total' => 6.5000, 'status' => 'Completed'],
            ['id' => 37, 'order_id' => 18, 'item_id' => 1, 'size' => 'Large', 'price' => 2.5000, 'qty' => 2, 'total' => 5.0000, 'status' => 'Completed'],
            ['id' => 38, 'order_id' => 18, 'item_id' => 6, 'size' => 'Large', 'price' => 3.6000, 'qty' => 1, 'total' => 3.6000, 'status' => 'Completed'],
            ['id' => 39, 'order_id' => 18, 'item_id' => 5, 'size' => null,    'price' => 1.0000, 'qty' => 2, 'total' => 2.0000, 'status' => 'Completed'],

            // Order 19 (total: 19.00 - split payment, skipping id 40)
            ['id' => 41, 'order_id' => 19, 'item_id' => 7,  'size' => null, 'price' => 2.5000, 'qty' => 3, 'total' => 7.5000, 'status' => 'Completed'],
            ['id' => 42, 'order_id' => 19, 'item_id' => 3,  'size' => null, 'price' => 2.5000, 'qty' => 2, 'total' => 5.0000, 'status' => 'Completed'],
            ['id' => 43, 'order_id' => 19, 'item_id' => 9,  'size' => null, 'price' => 1.5000, 'qty' => 1, 'total' => 1.5000, 'status' => 'Completed'],
            ['id' => 44, 'order_id' => 19, 'item_id' => 2,  'size' => null, 'price' => 3.0000, 'qty' => 1, 'total' => 3.0000, 'status' => 'Completed'],
            ['id' => 45, 'order_id' => 19, 'item_id' => 10, 'size' => null, 'price' => 2.0000, 'qty' => 1, 'total' => 2.0000, 'status' => 'Completed'],

            // Order 20 (total: 28.00 - split payment)
            ['id' => 46, 'order_id' => 20, 'item_id' => 8,  'size' => 'Small', 'price' => 3.7500, 'qty' => 2, 'total' => 7.5000, 'status' => 'Completed'],
            ['id' => 47, 'order_id' => 20, 'item_id' => 6,  'size' => 'Small', 'price' => 2.5000, 'qty' => 1, 'total' => 2.5000, 'status' => 'Completed'],
            ['id' => 48, 'order_id' => 20, 'item_id' => 1,  'size' => 'Small', 'price' => 1.5000, 'qty' => 3, 'total' => 4.5000, 'status' => 'Completed'],
            ['id' => 49, 'order_id' => 20, 'item_id' => 4,  'size' => null,    'price' => 1.5000, 'qty' => 2, 'total' => 3.0000, 'status' => 'Completed'],
            ['id' => 50, 'order_id' => 20, 'item_id' => 5,  'size' => null,    'price' => 1.0000, 'qty' => 1, 'total' => 1.0000, 'status' => 'Completed'],
            ['id' => 51, 'order_id' => 20, 'item_id' => 3,  'size' => null,    'price' => 2.5000, 'qty' => 1, 'total' => 2.5000, 'status' => 'Completed'],
            ['id' => 52, 'order_id' => 20, 'item_id' => 7,  'size' => null,    'price' => 2.5000, 'qty' => 2, 'total' => 5.0000, 'status' => 'Completed'],
            ['id' => 53, 'order_id' => 20, 'item_id' => 10, 'size' => null,    'price' => 2.0000, 'qty' => 1, 'total' => 2.0000, 'status' => 'Completed'],
        ]);
    }
}
