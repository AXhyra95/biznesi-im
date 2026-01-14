<?php
namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class RolesSeeder extends Seeder
{
    public function run(){

        // DB::table('roles')->insert([
        //     [
        //         'id' => '1',
        //         'name' => 'admin',
        //         'desc' => 'Administrator',
        //         'guard_name' => 'web',
        //         'created_at' => date('Y-m-d H:i:s'),
        //         'updated_at' => date('Y-m-d H:i:s')
        //     ],
        //     [
        //         'id' => '2',
        //         'name' => 'klient',
        //         'desc' => 'Klient',
        //         'guard_name' => 'web',
        //         'created_at' => date('Y-m-d H:i:s'),
        //         'updated_at' => date('Y-m-d H:i:s')
        //     ],
        //     [
        //         'id' => '3',
        //         'name' => 'furnitor',
        //         'desc' => 'Furnitor',
        //         'guard_name' => 'web',
        //         'created_at' => date('Y-m-d H:i:s'),
        //         'updated_at' => date('Y-m-d H:i:s')
        //     ],
        //     [
        //         'id' => '4',
        //         'name' => 'superadmin',
        //         'desc' => 'Super Admin',
        //         'guard_name' => 'web',
        //         'created_at' => date('Y-m-d H:i:s'),
        //         'updated_at' => date('Y-m-d H:i:s')
        //     ]
        // ]);

        // // Rolit te super adminit i japim privilegjet.
        // DB::table('role_has_permissions')->insert([
        //     ['role_id' => '4','permission_id' => '7'],
        //     ['role_id' => '4','permission_id' => '8'],
        //     ['role_id' => '4','permission_id' => '9'],
        //     ['role_id' => '4','permission_id' => '10'],
        //     ['role_id' => '4','permission_id' => '11'],
        //     ['role_id' => '4','permission_id' => '12'],
        //     ['role_id' => '4','permission_id' => '13'],
        //     ['role_id' => '4','permission_id' => '14'],
        //     ['role_id' => '4','permission_id' => '15'],
        //     ['role_id' => '4','permission_id' => '16'],
        //     ['role_id' => '4','permission_id' => '17'],
        //     ['role_id' => '4','permission_id' => '38'],
        //     ['role_id' => '4','permission_id' => '39'],
        //     ['role_id' => '4','permission_id' => '93'],
        //     ['role_id' => '4','permission_id' => '94'],
        //     ['role_id' => '4','permission_id' => '95'],
        //     ['role_id' => '4','permission_id' => '96'],
        //     ['role_id' => '4','permission_id' => '97'],
        //     ['role_id' => '4','permission_id' => '98'],
        //     ['role_id' => '4','permission_id' => '115'],
        //     ['role_id' => '4','permission_id' => '116']
        // ]);
    }
}
