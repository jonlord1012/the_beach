<?php
// app/Database/Seeds/MenuGroupsSeeder.php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MenuGroupsSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'id' => 1,
                'name' => 'MAIN NAVIGATION',
                'icon' => 'fas fa-bars',
                'order_number' => 1,
                'is_active' => 1,
                'created_at' => '2025-10-02 01:14:03',
                'updated_at' => null
            ],
            [
                'id' => 2,
                'name' => 'ACCOUNTING',
                'icon' => 'fas fa-chart-bar',
                'order_number' => 3,
                'is_active' => 1,
                'created_at' => '2025-10-02 01:14:20',
                'updated_at' => null
            ],
            [
                'id' => 3,
                'name' => 'REPORTS',
                'icon' => 'fas fa-file-alt',
                'order_number' => 4,
                'is_active' => 1,
                'created_at' => '2025-10-02 01:14:31',
                'updated_at' => null
            ],
            [
                'id' => 4,
                'name' => 'SYSTEM',
                'icon' => 'fas fa-cogs',
                'order_number' => 5,
                'is_active' => 1,
                'created_at' => '2025-10-02 01:14:42',
                'updated_at' => null
            ],
            [
                'id' => 5,
                'name' => 'MASTER DATA',
                'icon' => 'fas fa-th',
                'order_number' => 2,
                'is_active' => 1,
                'created_at' => '2025-10-02 01:16:02',
                'updated_at' => null
            ],
            [
                'id' => 6,
                'name' => 'test',
                'icon' => 'fas fa-cogs',
                'order_number' => 5,
                'is_active' => 1,
                'created_at' => '2025-10-02 23:03:44',
                'updated_at' => '2025-10-02 23:03:44'
            ]
        ];

        $this->db->table('menu_groups')->insertBatch($data);
    }
}