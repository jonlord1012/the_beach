<?php
// app/Database/Seeds/AccountsSeeder.php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AccountsSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['id' => 1, 'group_id' => 1, 'code' => 'AL-1010', 'name' => 'KAS UTAMA', 'is_debit' => 1, 'description' => null, 'is_active' => 1, 'created_at' => '2025-09-17 03:40:07', 'updated_at' => null],
            ['id' => 2, 'group_id' => 1, 'code' => 'AL-1011', 'name' => 'KAS BENDAHARA', 'is_debit' => 1, 'description' => null, 'is_active' => 1, 'created_at' => '2025-09-17 03:40:07', 'updated_at' => null],
            ['id' => 3, 'group_id' => 1, 'code' => 'AL-1012', 'name' => 'KAS KEBERSIHAN', 'is_debit' => 1, 'description' => null, 'is_active' => 1, 'created_at' => '2025-09-17 03:40:07', 'updated_at' => null],
            // ... (include all 102 accounts from your data)
            // I'll show a few more examples, but you'll want to include all of them
            ['id' => 52, 'group_id' => 2, 'code' => 'L-2010', 'name' => 'HUTANG', 'is_debit' => 0, 'description' => null, 'is_active' => 1, 'created_at' => '2025-09-17 03:40:07', 'updated_at' => null],
            ['id' => 53, 'group_id' => 2, 'code' => 'L-2020', 'name' => 'HUTANG GAJI', 'is_debit' => 0, 'description' => null, 'is_active' => 1, 'created_at' => '2025-09-17 03:40:07', 'updated_at' => null],
            // Continue with all accounts...
            ['id' => 102, 'group_id' => 5, 'code' => 'X-5900', 'name' => 'BEBAN LAIN-LAIN', 'is_debit' => 1, 'description' => null, 'is_active' => 1, 'created_at' => '2025-09-17 03:40:07', 'updated_at' => null],
        ];

        // Use disableForeignKeyChecks for bulk insert with foreign keys
        $this->db->disableForeignKeyChecks();
        $this->db->table('accounts')->insertBatch($data);
        $this->db->enableForeignKeyChecks();
    }
}