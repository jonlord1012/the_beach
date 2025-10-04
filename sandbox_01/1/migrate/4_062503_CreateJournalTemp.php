<?php
// app/Database/Migrations/2025-10-03-062503_CreateJournalTemp.php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateJournalTemp extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true
            ],
            'user_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => false,
                'comment' => 'The user who is creating this entry'
            ],
            'type' => [
                'type' => 'ENUM',
                'constraint' => ['debit','credit'],
                'null' => false,
                'comment' => 'Is this line a Debit or Credit?'
            ],
            'account_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => false
            ],
            'amount' => [
                'type' => 'DECIMAL',
                'constraint' => '15,2',
                'null' => false
            ],
            'transaction_date' => [
                'type' => 'DATE',
                'null' => false
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => true
            ],
            'reference_id' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => true
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
                'default' => 'CURRENT_TIMESTAMP'
            ]
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('account_id');
        $this->forge->addKey('user_id');
        $this->forge->addForeignKey('account_id', 'accounts', 'id', 'RESTRICT', 'RESTRICT');
        $this->forge->createTable('journal_temp');
    }

    public function down()
    {
        $this->forge->dropTable('journal_temp');
    }
}