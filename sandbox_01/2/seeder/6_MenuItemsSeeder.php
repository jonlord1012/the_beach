<?php
// app/Database/Seeds/MenuItemsSeeder.php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MenuItemsSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'id' => 3, 'menu_group_id' => 1, 'parent_id' => null, 
                'name' => 'Dashboard', 'url' => 'dashboard', 'permission' => 'dashboard.view',
                'icon' => 'fas fa-tachometer-alt', 'order_number' => 1, 'is_active' => 1,
                'created_at' => '2025-10-02 01:17:22', 'updated_at' => null
            ],
            [
                'id' => 4, 'menu_group_id' => 5, 'parent_id' => null, 
                'name' => 'Chart Of Account', 'url' => 'accounts', 'permission' => 'accounts.view',
                'icon' => 'fas fa-th', 'order_number' => 1, 'is_active' => 1,
                'created_at' => '2025-10-02 01:18:48', 'updated_at' => null
            ],
            [
                'id' => 5, 'menu_group_id' => 2, 'parent_id' => null, 
                'name' => 'Jurnal Entries', 'url' => 'transactions', 'permission' => 'transactions.view',
                'icon' => 'fas fa-book', 'order_number' => 1, 'is_active' => 1,
                'created_at' => '2025-10-02 01:19:49', 'updated_at' => null
            ],
            [
                'id' => 6, 'menu_group_id' => 3, 'parent_id' => 7, 
                'name' => 'Cash Flow Statement', 'url' => 'reports/cash-flow-statement', 'permission' => 'reports.view',
                'icon' => 'fas fa-water', 'order_number' => 2, 'is_active' => 1,
                'created_at' => '2025-10-02 01:20:39', 'updated_at' => null
            ],
            [
                'id' => 7, 'menu_group_id' => 3, 'parent_id' => null, 
                'name' => 'Financial Reports', 'url' => 'reports', 'permission' => 'reports.view',
                'icon' => 'fas fa-chart-bar', 'order_number' => 1, 'is_active' => 1,
                'created_at' => '2025-10-02 01:20:59', 'updated_at' => null
            ],
            [
                'id' => 8, 'menu_group_id' => 3, 'parent_id' => 7, 
                'name' => 'General Ledger', 'url' => 'reports/general-ledger', 'permission' => 'reports.view',
                'icon' => 'fas fa-file-invoice', 'order_number' => 3, 'is_active' => 1,
                'created_at' => '2025-10-02 01:21:25', 'updated_at' => null
            ],
            [
                'id' => 9, 'menu_group_id' => 3, 'parent_id' => 7, 
                'name' => 'Balance Sheet', 'url' => 'reports/balance-sheet', 'permission' => 'reports.view',
                'icon' => 'fas fa-file-invoice-dollar', 'order_number' => 4, 'is_active' => 1,
                'created_at' => '2025-10-02 01:21:43', 'updated_at' => null
            ],
            [
                'id' => 10, 'menu_group_id' => 3, 'parent_id' => 7, 
                'name' => 'Income Statement', 'url' => 'reports/income-statement', 'permission' => 'reports.view',
                'icon' => 'fas fa-chart-line', 'order_number' => 5, 'is_active' => 1,
                'created_at' => '2025-10-02 01:22:00', 'updated_at' => null
            ],
            [
                'id' => 11, 'menu_group_id' => 4, 'parent_id' => null, 
                'name' => 'User Management', 'url' => 'users', 'permission' => 'users.view',
                'icon' => 'fas fa-users', 'order_number' => 1, 'is_active' => 1,
                'created_at' => '2025-10-02 01:22:45', 'updated_at' => null
            ],
            [
                'id' => 12, 'menu_group_id' => 4, 'parent_id' => null, 
                'name' => 'Menu Management', 'url' => 'menus', 'permission' => 'menus.view',
                'icon' => 'fas fa-list', 'order_number' => 2, 'is_active' => 1,
                'created_at' => '2025-10-02 01:27:14', 'updated_at' => null
            ],
            [
                'id' => 13, 'menu_group_id' => 4, 'parent_id' => null, 
                'name' => 'Role Management', 'url' => 'roles', 'permission' => 'roles.view',
                'icon' => 'fas fa-user-shield', 'order_number' => 3, 'is_active' => 1,
                'created_at' => '2025-10-02 01:28:02', 'updated_at' => null
            ],
            [
                'id' => 14, 'menu_group_id' => 3, 'parent_id' => 7, 
                'name' => 'Trial Balance', 'url' => 'reports/trial-balance', 'permission' => 'reports.view',
                'icon' => 'fas fa-balance-scale', 'order_number' => 4, 'is_active' => 1,
                'created_at' => '2025-10-02 01:30:26', 'updated_at' => null
            ]
        ];

        $this->db->disableForeignKeyChecks();
        $this->db->table('menu_items')->insertBatch($data);
        $this->db->enableForeignKeyChecks();
    }
}