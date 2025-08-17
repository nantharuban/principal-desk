<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         User::create([
            'name' => 'Nantharuban',
            'email' => 'j.nantharuabn@egmail.com',
            'password' => Hash::make('password'), // You can use Hash::make if preferred
        ]);
    }
}
