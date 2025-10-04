<?php
// app/Database/Seeds/JournalSeeder.php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class JournalSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'id' => 1,
                'transaction_date' => '2025-09-23',
                'account_id' => 78,
                'debit' => 500000.00,
                'credit' => 0.00,
                'description' => 'Bayar Uang izin buang sampah RT 11/12 Bulan September 2025',
                'reference_id' => 'REF-1758655599',
                'is_reversal' => 0,
                'reverses_transaction_id' => null,
                'created_at' => '2025-09-24 02:32:01'
            ],
            [
                'id' => 2,
                'transaction_date' => '2025-09-23',
                'account_id' => 71,
                'debit' => 150000.00,
                'credit' => 0.00,
                'description' => 'Bayar Uang izin buang sampah RT 11/12 Bulan September 2025',
                'reference_id' => 'REF-1758655599',
                'is_reversal' => 0,
                'reverses_transaction_id' => null,
                'created_at' => '2025-09-24 02:32:01'
            ],
            // ... include all your journal entries
        ];

        $this->db->disableForeignKeyChecks();
        $this->db->table('journal')->insertBatch($data);
        $this->db->enableForeignKeyChecks();
    }
}