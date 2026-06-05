<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePaymentsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'auto_increment' => true],
            'payment_date' => ['type' => 'DATE', 'null' => false],
            'payment_ref' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => false],
            'order_id' => ['type' => 'INT', 'null' => false],
            'amount_due' => ['type' => 'DECIMAL', 'constraint' => '10,4', 'null' => false],
            'tips' => ['type' => 'DECIMAL', 'constraint' => '10,4', 'default' => '0'],
            'discount' => ['type' => 'DECIMAL', 'constraint' => '10,4', 'default' => '0'],
            'total_paid' => ['type' => 'DECIMAL', 'constraint' => '10,4', 'null' => false],
            'payment_type' => ['type' => 'ENUM', 'constraint' => ['Card', 'Cash'], 'null' => false],
            'payment_status' => ['type' => 'ENUM', 'constraint' => ['Completed', 'Refunded', 'Pending'], 'default' => 'Completed'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('order_id', false, false, 'idx_payments_order_id');
        $this->forge->addForeignKey('order_id', 'orders', 'id');
        $this->forge->createTable('payments');
    }

    public function down()
    {
        $this->forge->dropTable('payments');
    }
}
