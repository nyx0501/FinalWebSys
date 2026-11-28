<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $staff = [
            ['username' => 'tsmith', 'full_name' => 'Thomas Cedric Smith'],
            ['username' => 'rfernandez', 'full_name' => 'Rhea Fernandez'],
            ['username' => 'mtorres', 'full_name' => 'Miguel Torres'],
            ['username' => 'inavarro', 'full_name' => 'Isabel Navarro'],
            ['username' => 'dramos', 'full_name' => 'Daniel Ramos'],
        ];

        foreach ($staff as $member) {
            User::updateOrCreate(['username' => $member['username']], $member + ['password' => 'password']);
        }
    }
}