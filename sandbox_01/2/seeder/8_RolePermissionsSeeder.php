<?php
// app/Database/Seeds/RolePermissionsSeeder.php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RolePermissionsSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['id' => 1, 'role_name' => 'superadmin', 'permission' => '.*', 'description' => 'Full system access', 'created_at' => '2025-10-02 16:49:34', 'updated_at' => null],
            ['id' => 15, 'role_name' => 'accountant', 'permission' => 'accounts.view', 'description' => 'View accounts', 'created_at' => '2025-10-02 16:49:34', 'updated_at' => null],
            ['id' => 16, 'role_name' => 'accountant', 'permission' => 'accounts.create', 'description' => 'Create accounts', 'created_at' => '2025-10-02 16:49:34', 'updated_at' => null],
            ['id' => 17, 'role_name' => 'accountant', 'permission' => 'accounts.edit', 'description' => 'Edit accounts', 'created_at' => '2025-10-02 16:49:34', 'updated_at' => null],
            ['id' => 18, 'role_name' => 'accountant', 'permission' => 'transactions.view', 'description' => 'View transactions', 'created_at' => '2025-10-02 16:49:34', 'updated_at' => null],
            ['id' => 19, 'role_name' => 'accountant', 'permission' => 'transactions.create', 'description' => 'Create transactions', 'created_at' => '2025-10-02 16:49:34', 'updated_at' => null],
            ['id' => 20, 'role_name' => 'accountant', 'permission' => 'transactions.edit', 'description' => 'Edit transactions', 'created_at' => '2025-10-02 16:49:34', 'updated_at' => null],
            ['id' => 21, 'role_name' => 'accountant', 'permission' => 'reports.view', 'description' => 'View reports', 'created_at' => '2025-10-02 16:49:34', 'updated_at' => null],
            ['id' => 22, 'role_name' => 'viewer', 'permission' => 'accounts.view', 'description' => 'View accounts', 'created_at' => '2025-10-02 16:49:34', 'updated_at' => null],
            ['id' => 23, 'role_name' => 'viewer', 'permission' => 'transactions.view', 'description' => 'View transactions', 'created_at' => '2025-10-02 16:49:34', 'updated_at' => null],
            ['id' => 24, 'role_name' => 'viewer', 'permission' => 'reports.view', 'description' => 'View reports', 'created_at' => '2025-10-02 16:49:34', 'updated_at' => null],
            ['id' => 25, 'role_name' => 'admin', 'permission' => 'users.view', 'description' => 'View Users', 'created_at' => '2025-10-02 10:42:42', 'updated_at' => '2025-10-02 10:42:42'],
            ['id' => 26, 'role_name' => 'admin', 'permission' => 'users.create', 'description' => 'Create Users', 'created_at' => '2025-10-02 10:42:42', 'updated_at' => '2025-10-02 10:42:42'],
            ['id' => 27, 'role_name' => 'admin', 'permission' => 'users.edit', 'description' => 'Edit Users', 'created_at' => '2025-10-02 10:42:42', 'updated_at' => '2025-10-02 10:42:42'],
            ['id' => 28, 'role_name' => 'admin', 'permission' => 'menus.view', 'description' => 'View Menu Management', 'created_at' => '2025-10-02 10:42:42', 'updated_at' => '2025-10-02 10:42:42'],
            ['id' => 29, 'role_name' => 'admin', 'permission' => 'menus.create', 'description' => 'Create Menu Items', 'created_at' => '2025-10-02 10:42:42', 'updated_at' => '2025-10-02 10:42:42'],
            ['id' => 30, 'role_name' => 'admin', 'permission' => 'menus.edit', 'description' => 'Edit Menu Items', 'created_at' => '2025-10-02 10:42:42', 'updated_at' => '2025-10-02 10:42:42'],
            ['id' => 31, 'role_name' => 'admin', 'permission' => 'accounts.view', 'description' => 'View Chart of Accounts', 'created_at' => '2025-10-02 10:42:42', 'updated_at' => '2025-10-02 10:42:42'],
            ['id' => 32, 'role_name' => 'admin', 'permission' => 'accounts.create', 'description' => 'Create Accounts', 'created_at' => '2025-10-02 10:42:42', 'updated_at' => '2025-10-02 10:42:42'],
            ['id' => 33, 'role_name' => 'admin', 'permission' => 'accounts.edit', 'description' => 'Edit Accounts', 'created_at' => '2025-10-02 10:42:42', 'updated_at' => '2025-10-02 10:42:42'],
            ['id' => 34, 'role_name' => 'admin', 'permission' => 'transactions.view', 'description' => 'View Journal Entries', 'created_at' => '2025-10-02 10:42:42', 'updated_at' => '2025-10-02 10:42:42'],
            ['id' => 35, 'role_name' => 'admin', 'permission' => 'transactions.create', 'description' => 'Create Transactions', 'created_at' => '2025-10-02 10:42:42', 'updated_at' => '2025-10-02 10:42:42'],
            ['id' => 36, 'role_name' => 'admin', 'permission' => 'transactions.edit', 'description' => 'Edit Transactions', 'created_at' => '2025-10-02 10:42:42', 'updated_at' => '2025-10-02 10:42:42'],
            ['id' => 37, 'role_name' => 'admin', 'permission' => 'reports.view', 'description' => 'View Financial Reports', 'created_at' => '2025-10-02 10:42:42', 'updated_at' => '2025-10-02 10:42:42'],
            ['id' => 38, 'role_name' => 'admin', 'permission' => 'reports.export', 'description' => 'Export Reports', 'created_at' => '2025-10-02 10:42:42', 'updated_at' => '2025-10-02 10:42:42'],
            ['id' => 39, 'role_name' => 'admin', 'permission' => 'dashboard.view', 'description' => 'View Dashboard', 'created_at' => '2025-10-02 10:42:42', 'updated_at' => '2025-10-02 10:42:42']
        ];

        $this->db->table('role_permissions')->insertBatch($data);
    }
}