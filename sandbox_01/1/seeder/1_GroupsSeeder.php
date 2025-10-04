<?php
// app/Database/Seeds/GroupsSeeder.php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class GroupsSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'id' => 1,
                'code' => 'A',
                'name' => 'ASSETS',
                'category' => 'ASSETS',
                'is_debit' => 1,
                'description' => null,
                'created_at' => '2025-09-17 03:40:07',
                'updated_at' => null
            ],
            [
                'id' => 2,
                'code' => 'L',
                'name' => 'LIABILITIES',
                'category' => 'LIABILITIES',
                'is_debit' => 0,
                'description' => null,
                'created_at' => '2025-09-17 03:40:07',
                'updated_at' => null
            ],
            [
                'id' => 3,
                'code' => 'E',
                'name' => 'EQUITY',
                'category' => 'EQUITY',
                'is_debit' => 0,
                'description' => null,
                'created_at' => '2025-09-17 03:40:07',
                'updated_at' => null
            ],
            [
                'id' => 4,
                'code' => 'R',
                'name' => 'REVENUE',
                'category' => 'REVENUE',
                'is_debit' => 0,
                'description' => null,
                'created_at' => '2025-09-17 03:40:07',
                'updated_at' => null
            ],
            [
                'id' => 5,
                'code' => 'X',
                'name' => 'EXPENSES',
                'category' => 'EXPENSES',
                'is_debit' => 1,
                'description' => null,
                'created_at' => '2025-09-17 03:40:07',
                'updated_at' => null
            ],
            [
                'id' => 6,
                'code' => 'O',
                'name' => 'OTHER INCOME & EXPENSES',
                'category' => 'OTHER INCOME & EXPENSES',
                'is_debit' => 0,
                'description' => null,
                'created_at' => '2025-09-17 03:40:07',
                'updated_at' => null
            ],
            [
                'id' => 7,
                'code' => 'Z',
                'name' => 'TEMP ACCOUNT',
                'category' => 'TEMP ACCOUNT',
                'is_debit' => 0,
                'description' => null,
                'created_at' => '2025-09-17 03:40:07',
                'updated_at' => null
            ]
        ];

        $this->db->table('groups')->insertBatch($data);
    }
}