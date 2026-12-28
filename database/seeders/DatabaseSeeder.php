<?php

namespace Database\\Seeders;

use Illuminate\\Database\\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Populate the local demo workspace with fictional sample data.
     */
    public function run(): void
    {
        $this->call(DemoDataSeeder::class);
    }
}
