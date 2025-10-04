<?php
// app/Database/Seeds/GroupMenuAccessSeeder.php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class GroupMenuAccessSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['id' => 1, 'group_name' => 'superadmin', 'menu_item_id' => 3, 'can_access' => 1, 'created_at' => '2025-10-02 14:15:59'],
            ['id' => 2, 'group_name' => 'superadmin', 'menu_item_id' => 4, 'can_access' => 1, 'created_at' => '2025-10-02 14:16:07'],
            ['id' => 3, 'group_name' => 'superadmin', 'menu_item_id' => 5, 'can_access' => 1, 'created_at' => '2025-10-02 14:16:10'],
            ['id' => 4, 'group_name' => 'superadmin', 'menu_item_id' => 6, 'can_access' => 1, 'created_at' => '2025-10-02 14:16:13'],
            ['id' => 5, 'group_name' => 'superadmin', 'menu_item_id' => 7, 'can_access' => 1, 'created_at' => '2025-10-02 14:16:16'],
            ['id' => 6, 'group_name' => 'superadmin', 'menu_item_id' => 8, 'can_access' => 1, 'created_at' => '2025-10-02 14:16:22'],
            ['id' => 7, 'group_name' => 'superadmin', 'menu_item_id' => 9, 'can_access' => 1, 'created_at' => '2025-10-02 14:16:25'],
            ['id' => 8, 'group_name' => 'superadmin', 'menu_item_id' => 10, 'can_access' => 1, 'created_at' => '2025-10-02 14:16:29'],
            ['id' => 10, 'group_name' => 'superadmin', 'menu_item_id' => 11, 'can_access' => 1, 'created_at' => '2025-10-02 14:16:33'],
            ['id' => 11, 'group_name' => 'superadmin', 'menu_item_id' => 12, 'can_access' => 1, 'created_at' => '2025-10-02 14:16:38'],
            ['id' => 12, 'group_name' => 'superadmin', 'menu_item_id' => 13, 'can_access' => 1, 'created_at' => '2025-10-02 14:16:40'],
            ['id' => 13, 'group_name' => 'superadmin', 'menu_item_id' => 14, 'can_access' => 1, 'created_at' => '2025-10-02 14:16:43']
        ];

        $this->db->disableForeignKeyChecks();
        $this->db->table('group_menu_access')->insertBatch($data);
        $this->db->enableForeignKeyChecks();
    }
}