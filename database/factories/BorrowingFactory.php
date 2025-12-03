<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;
use Carbon\Carbon;

class BorrowingFactory extends Factory
{
    public function definition()
    {
        $borrowedAt = $this->faker->dateTimeBetween('-30 days', 'now');
        
        return [
            'user_id' => User::factory(),
            'book_id' => Book::factory(),
            'borrowed_at' => $borrowedAt,
            'due_date' => Carbon::parse($borrowedAt)->addDays(14),
            'returned_at' => null,
            'status' => 'borrowed',
        ];
    }
}