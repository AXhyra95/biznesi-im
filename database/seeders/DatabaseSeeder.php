<?php

namespace Database\Seeders;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{

    public function run()
    {
        $this->call([PrivilegjetSeeder::class]);
        $this->call([RolesSeeder::class]);
        $this->call([UserSeeder::class]);
        $this->call([ParametratSeeder::class]);
    }
}
