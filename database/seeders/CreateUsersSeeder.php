<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;



class CreateUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'chuflun@example.com'],
            [
                'name' => 'Chuflun',
                'username' => 'chuflun',
                'password' => Hash::make('thx1138'),
                'email_verified_at' => now(),
            ]
        );
        User::firstOrCreate(
            ['email' => 'irene@example.com'],
            [
                'name' => 'Irene Ferrer',
                'username' => 'iferrer',
                'password' => Hash::make('thx1138'),
                'email_verified_at' => now(),
            ]
        );
        User::firstOrCreate(
            ['email' => 'edu@example.com'],
            [
                'name' => 'Eduardo Valle',
                'username' => 'evalle',
                'password' => Hash::make('thx1138'),
                'email_verified_at' => now(),
            ]
        );
    }
}
