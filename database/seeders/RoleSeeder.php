<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'owner', 'display_name' => 'Owner'],
            ['name' => 'admin_cabang', 'display_name' => 'Admin Cabang'],
            ['name' => 'kasir', 'display_name' => 'Kasir'],
            ['name' => 'kurir', 'display_name' => 'Kurir'],
        ];

        foreach ($roles as $role) {
            DB::table('roles')->updateOrInsert(
                ['name' => $role['name']],
                $role + [
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}