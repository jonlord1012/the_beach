<?php
// app/Database/Seeds/DatabaseSeeder.php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call('GroupsSeeder');
        $this->call('AccountsSeeder');
        $this->call('JournalSeeder');
    }
}