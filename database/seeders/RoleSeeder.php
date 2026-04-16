<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $roles = [
            [
                'name'        => 'Super Admin',
                'slug'        => 'super-admin',
                'description' => 'Memiliki akses penuh ke seluruh sistem',
                'is_active'   => true,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'Admin',
                'slug'        => 'admin',
                'description' => 'Memiliki akses pengelolaan data utama',
                'is_active'   => true,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'Manager',
                'slug'        => 'manager',
                'description' => 'Memiliki akses manajerial dan laporan',
                'is_active'   => true,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'Staff',
                'slug'        => 'staff',
                'description' => 'Memiliki akses operasional standar',
                'is_active'   => true,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'Guest',
                'slug'        => 'guest',
                'description' => 'Memiliki akses hanya untuk melihat data',
                'is_active'   => false,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ];

        DB::table('roles')->insert($roles);
    }
}
