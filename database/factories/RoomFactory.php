<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;


class RoomFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'Ruang ' . $this->faker->word(),
            'description' => $this->faker->sentence(10),
            'capacity' => $this->faker->numberBetween(5, 20),
        ];
    }
}
