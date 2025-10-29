<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'staf@example.com'],
            [
                'name' => 'Staf Default',
                'password' => Hash::make('123456'),
                'role' => 'staff',
            ]
        );
    }
}
