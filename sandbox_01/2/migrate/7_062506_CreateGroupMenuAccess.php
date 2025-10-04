<?php
// app/Database/Migrations/2025-10-03-062506_CreateGroupMenuAccess.php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateGroupMenuAccess extends Migration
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
            'group_name' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => false
            ],
            'menu_item_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => false
            ],
            'can_access' => [
                'type' => 'TINYINT',
                'constraint' => 1,
                'null' => false,
                'default' => 1
            ],
            'created_at' => [
                'type' => 'TIMESTAMP',
                'null' => false,
                'default' => 'CURRENT_TIMESTAMP'
            ]
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey(['group_name', 'menu_item_id']);
        $this->forge->addKey('menu_item_id');
        $this->forge->addForeignKey('menu_item_id', 'menu_items', 'id', 'RESTRICT', 'RESTRICT');
        $this->forge->createTable('group_menu_access');
    }

    public function down()
    {
        $this->forge->dropTable('group_menu_access');
    }
}