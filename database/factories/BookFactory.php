<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class BookFactory extends Factory
{
    public function definition()
    {
        $totalCopies = $this->faker->numberBetween(1, 10);
        
        return [
            'title' => $this->faker->sentence(3),
            'author' => $this->faker->name(),
            'isbn' => $this->faker->isbn13(),
            'description' => $this->faker->paragraph(),
            'total_copies' => $totalCopies,
            'available_copies' => $totalCopies,
            'status' => 'available',
        ];
    }
}