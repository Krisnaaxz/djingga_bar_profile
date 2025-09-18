<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;


// class RolePermissionSeeder extends Seeder
// {
//     /**
//      * Run the database seeds.
//      */
//     public function run(): void
//     {
//         //
//         $permission = [
//             'manage hero section',
//             'manage menu',
//             'manage gallery',
//             'manage contact',
//         ];

//         foreach ($permission as $permission) {
//             Permission::firstOrCreate(
//                 [
//                     'name' => $permission
//                 ]
//                 );
//         }

//         $superAdminRole = Role::firstOrCreate([
//                 'name' => 'super_admin'
//             ]);

//         $user = User::create([
//             'name' => 'AdminDjingga',
//             'email' => 'super@admin.com',
//             'password' => bcrypt('12345678'),
//         ]);

//         $user->assignRole($superAdminRole);
//     }
// }
