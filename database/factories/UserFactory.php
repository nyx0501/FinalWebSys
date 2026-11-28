<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'username' => fake()->unique()->lexify('user_????????'),
            'full_name' => fake()->name(),
            'password' => 'password',
            'avatar' => null,
        ];
    }
}