<?php

namespace Database\Factories;

use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Borrowing>
 */
class BorrowingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'book_id' => Book::factory(),
            'borrower_name' => fake()->name(),
            'borrower_id_number' => fake()->numerify('2024-#####'),
            'borrowed_at' => now()->subDays(3),
            'due_date' => now()->addDays(7),
            'returned_at' => null,
        ];
    }

    public function returned()
    {
        return $this->state(fn () => [
            'borrowed_at' => now()->subDays(10),
            'due_date' => now()->subDays(3),
            'returned_at' => now()->subDays(5),
        ]);
    }

    public function overdue()
    {
        return $this->state(fn () => [
            'borrowed_at' => now()->subDays(20),
            'due_date' => now()->subDays(5),
        ]);
    }
}