<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        return [
            'email'    => $this->faker->unique()->safeEmail(),
            'password' => Hash::make('user123'),
            'rol'      => 'user',
        ];
    }

    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'rol'      => 'admin',
            'password' => Hash::make('admin123'),
        ]);
    }
}