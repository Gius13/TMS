<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        if (User::count() === 0) {

            User::create([
                'name' => 'Giuseppe',
                'password' => Hash::make('Milord.13'),
                'ruolo' => 'admin',
            ]);

        }
    }
}
