<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run()
    {
        // Seed menus
        $this->db->table('menus')->insertBatch([
            ['id' => 1, 'name' => 'Food'],
            ['id' => 2, 'name' => 'Drinks'],
        ]);

        // Seed categories
        $this->db->table('categories')->insertBatch([
            ['id' => 1, 'name' => 'Starters', 'menu_id' => 1],
            ['id' => 2, 'name' => 'Soft Drinks', 'menu_id' => 2],
            ['id' => 3, 'name' => 'Mains', 'menu_id' => 1],
            ['id' => 4, 'name' => 'Desserts', 'menu_id' => 2],
            ['id' => 5, 'name' => 'Hot Drinks', 'menu_id' => 2],
        ]);

        // Seed menu_items
        $this->db->table('menu_items')->insertBatch([
            ['id' => 1,  'name' => 'Item1',  'category_id' => 1, 'menu_id' => 1],
            ['id' => 2,  'name' => 'Item2',  'category_id' => 1, 'menu_id' => 1],
            ['id' => 3,  'name' => 'Item3',  'category_id' => 2, 'menu_id' => 2],
            ['id' => 4,  'name' => 'Item4',  'category_id' => 2, 'menu_id' => 2],
            ['id' => 5,  'name' => 'Item5',  'category_id' => 2, 'menu_id' => 1],
            ['id' => 6,  'name' => 'Item6',  'category_id' => 3, 'menu_id' => 1],
            ['id' => 7,  'name' => 'Item7',  'category_id' => 3, 'menu_id' => 1],
            ['id' => 8,  'name' => 'Item8',  'category_id' => 4, 'menu_id' => 2],
            ['id' => 9,  'name' => 'Item9',  'category_id' => 4, 'menu_id' => 2],
            ['id' => 10, 'name' => 'Item10', 'category_id' => 5, 'menu_id' => 2],
        ]);

        // Seed item_sizes
        $this->db->table('item_sizes')->insertBatch([
            ['item_id' => 1,  'size' => 'Small', 'price' => 1.5000],
            ['item_id' => 1,  'size' => 'Large', 'price' => 2.5000],
            ['item_id' => 2,  'size' => null,     'price' => 3.0000],
            ['item_id' => 3,  'size' => null,     'price' => 2.5000],
            ['item_id' => 4,  'size' => null,     'price' => 1.5000],
            ['item_id' => 5,  'size' => null,     'price' => 1.0000],
            ['item_id' => 6,  'size' => 'Small', 'price' => 2.5000],
            ['item_id' => 6,  'size' => 'Large', 'price' => 3.6000],
            ['item_id' => 7,  'size' => null,     'price' => 2.5000],
            ['item_id' => 8,  'size' => 'Small', 'price' => 3.7500],
            ['item_id' => 8,  'size' => 'Large', 'price' => 6.5000],
            ['item_id' => 9,  'size' => null,     'price' => 1.5000],
            ['item_id' => 10, 'size' => null,     'price' => 2.0000],
        ]);
    }
}
