<?php

namespace Database\Seeders;

use App\Models\Branch;
use Illuminate\Database\Seeder;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        Branch::firstOrCreate(
            ['code' => 'CBG-01'],
            [
                'name' => 'Laundry Mager Pusat',
                'address' => 'Jl. Soekarno Hatta No. 12, Malang',
                'phone' => '0812-3456-7890',
                'latitude' => -7.9666200,
                'longitude' => 112.6326320,
                'is_active' => true,
            ]
        );
    }
}
