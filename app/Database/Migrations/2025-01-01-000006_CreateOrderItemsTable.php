<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateOrderItemsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'auto_increment' => true],
            'order_id' => ['type' => 'INT', 'null' => false],
            'item_id' => ['type' => 'INT', 'null' => false],
            'size' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'price' => ['type' => 'DECIMAL', 'constraint' => '10,4', 'null' => false],
            'qty' => ['type' => 'INT', 'null' => false],
            'total' => ['type' => 'DECIMAL', 'constraint' => '10,4', 'null' => false],
            'status' => ['type' => 'VARCHAR', 'constraint' => 50, 'default' => 'Completed'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('order_id', false, false, 'idx_order_items_order_id');
        $this->forge->addForeignKey('order_id', 'orders', 'id');
        $this->forge->addForeignKey('item_id', 'menu_items', 'id');
        $this->forge->createTable('order_items');
    }

    public function down()
    {
        $this->forge->dropTable('order_items');
    }
}
