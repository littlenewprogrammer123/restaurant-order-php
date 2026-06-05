<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PaymentSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('payments')->insertBatch([
            ['id' => 1,  'payment_date' => '2025-10-01', 'payment_ref' => '100', 'order_id' => 10, 'amount_due' => 9.2500,  'tips' => 0.0000, 'discount' => 0.0000, 'total_paid' => 9.2500,  'payment_type' => 'Card', 'payment_status' => 'Completed'],
            ['id' => 2,  'payment_date' => '2025-10-01', 'payment_ref' => '101', 'order_id' => 11, 'amount_due' => 16.2000, 'tips' => 0.0000, 'discount' => 0.0000, 'total_paid' => 10.0000, 'payment_type' => 'Card', 'payment_status' => 'Completed'],
            ['id' => 3,  'payment_date' => '2025-10-01', 'payment_ref' => '102', 'order_id' => 11, 'amount_due' => 16.2000, 'tips' => 1.0000, 'discount' => 0.0000, 'total_paid' => 7.2000,  'payment_type' => 'Cash', 'payment_status' => 'Completed'],
            ['id' => 4,  'payment_date' => '2025-10-01', 'payment_ref' => '103', 'order_id' => 12, 'amount_due' => 14.2500, 'tips' => 2.0000, 'discount' => 0.0000, 'total_paid' => 16.2500, 'payment_type' => 'Card', 'payment_status' => 'Completed'],
            ['id' => 5,  'payment_date' => '2025-10-01', 'payment_ref' => '104', 'order_id' => 13, 'amount_due' => 15.0000, 'tips' => 0.0000, 'discount' => 1.5000, 'total_paid' => 13.5000, 'payment_type' => 'Cash', 'payment_status' => 'Completed'],
            ['id' => 6,  'payment_date' => '2025-10-01', 'payment_ref' => '105', 'order_id' => 14, 'amount_due' => 24.5000, 'tips' => 0.0000, 'discount' => 0.0000, 'total_paid' => 15.0000, 'payment_type' => 'Card', 'payment_status' => 'Completed'],
            ['id' => 7,  'payment_date' => '2025-10-01', 'payment_ref' => '106', 'order_id' => 14, 'amount_due' => 24.5000, 'tips' => 0.0000, 'discount' => 0.0000, 'total_paid' => 9.5000,  'payment_type' => 'Cash', 'payment_status' => 'Completed'],
            ['id' => 8,  'payment_date' => '2025-10-02', 'payment_ref' => '107', 'order_id' => 15, 'amount_due' => 11.6000, 'tips' => 0.0000, 'discount' => 0.0000, 'total_paid' => 11.6000, 'payment_type' => 'Card', 'payment_status' => 'Completed'],
            ['id' => 9,  'payment_date' => '2025-10-02', 'payment_ref' => '108', 'order_id' => 15, 'amount_due' => 11.6000, 'tips' => 0.0000, 'discount' => 0.0000, 'total_paid' => 11.6000, 'payment_type' => 'Card', 'payment_status' => 'Refunded'],
            ['id' => 10, 'payment_date' => '2025-10-03', 'payment_ref' => '109', 'order_id' => 16, 'amount_due' => 24.0000, 'tips' => 3.0000, 'discount' => 0.0000, 'total_paid' => 15.0000, 'payment_type' => 'Card', 'payment_status' => 'Completed'],
            ['id' => 11, 'payment_date' => '2025-10-03', 'payment_ref' => '110', 'order_id' => 16, 'amount_due' => 24.0000, 'tips' => 0.0000, 'discount' => 0.0000, 'total_paid' => 12.0000, 'payment_type' => 'Cash', 'payment_status' => 'Completed'],
            ['id' => 12, 'payment_date' => '2025-10-01', 'payment_ref' => '111', 'order_id' => 17, 'amount_due' => 16.5000, 'tips' => 0.0000, 'discount' => 2.0000, 'total_paid' => 14.5000, 'payment_type' => 'Card', 'payment_status' => 'Completed'],
            ['id' => 13, 'payment_date' => '2025-10-05', 'payment_ref' => '112', 'order_id' => 18, 'amount_due' => 17.1000, 'tips' => 0.0000, 'discount' => 0.0000, 'total_paid' => 10.0000, 'payment_type' => 'Cash', 'payment_status' => 'Completed'],
            ['id' => 14, 'payment_date' => '2025-10-05', 'payment_ref' => '113', 'order_id' => 18, 'amount_due' => 17.1000, 'tips' => 2.0000, 'discount' => 0.0000, 'total_paid' => 9.1000,  'payment_type' => 'Card', 'payment_status' => 'Completed'],
            ['id' => 15, 'payment_date' => '2025-10-01', 'payment_ref' => '114', 'order_id' => 19, 'amount_due' => 19.0000, 'tips' => 0.0000, 'discount' => 0.0000, 'total_paid' => 12.0000, 'payment_type' => 'Card', 'payment_status' => 'Completed'],
            ['id' => 16, 'payment_date' => '2025-10-01', 'payment_ref' => '115', 'order_id' => 19, 'amount_due' => 19.0000, 'tips' => 1.5000, 'discount' => 0.0000, 'total_paid' => 8.5000,  'payment_type' => 'Cash', 'payment_status' => 'Completed'],
            ['id' => 17, 'payment_date' => '2025-10-01', 'payment_ref' => '116', 'order_id' => 20, 'amount_due' => 28.0000, 'tips' => 0.0000, 'discount' => 3.0000, 'total_paid' => 25.0000, 'payment_type' => 'Card', 'payment_status' => 'Completed'],
        ]);
    }
}
