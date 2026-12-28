<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class OwnerSeeder extends Seeder
{
    public function run(): void
    {
        // Cari role Owner yang sudah dibuat RoleSeeder
        $ownerRole = Role::where('name', 'owner')->first();

        if (!$ownerRole) {
            throw new \Exception('Role owner belum tersedia.');
        }

        // Buat akun Owner
        $owner = User::firstOrCreate(
            ['email' => 'owner@laundrymager.com'],
            [
                'name' => 'Owner LaundryMager',
                'password' => Hash::make('Owner12345!'),
                'is_active' => true,
            ]
        );

        // Hubungkan akun dengan role Owner
        $owner->roles()->syncWithoutDetaching([
            $ownerRole->id
        ]);
    }
}