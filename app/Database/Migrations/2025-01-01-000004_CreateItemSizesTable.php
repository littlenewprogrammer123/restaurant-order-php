<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateItemSizesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'auto_increment' => true],
            'item_id' => ['type' => 'INT', 'null' => false],
            'size' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'price' => ['type' => 'DECIMAL', 'constraint' => '10,4', 'null' => false],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('item_id', 'menu_items', 'id');
        $this->forge->createTable('item_sizes');
    }

    public function down()
    {
        $this->forge->dropTable('item_sizes');
    }
}
