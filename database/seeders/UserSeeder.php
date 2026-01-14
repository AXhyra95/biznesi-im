<?php
namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(){

        // // Shtojme superadminin.
        // DB::table('users')->insert([
        //     [
        //         'id' => '1',
        //         'username' => 'superadmin',
        //         'email' => 'superadmin@gmail.com',
        //         'password' => '$2y$10$bu1Wnh9mAvOuUCiJH0rhKetNOc7Xekwkv8bzFzmZYwnvOxvkdKU06',
        //         'emer' => 'Super Administrator',
        //         'mbiemer' => 'Developer',
        //         'created_at' => date('Y-m-d H:i:s'),
        //         'updated_at' => date('Y-m-d H:i:s')
        //     ]
        // ]);

        // // I japim rolin.
        // DB::table('model_has_roles')->insert([
        //     [
        //         'role_id' => '4',
        //         'model_id' => '1',
        //         'model_type' => 'App\Models\User'
        //     ]
        // ]);
    }
}
