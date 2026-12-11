<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Borrowing>
 */
class BorrowingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $borrowedAt = fake()->dateTimeBetween('-2 months', 'now');

        return [
            'book_id' => Book::factory(),
            'borrower_name' => fake()->name(),
            'id_number' => fake()->numerify('ID-#####'),
            'borrowed_at' => $borrowedAt,
            'due_date' => (clone $borrowedAt)->modify('+14 days'),
            'returned_at' => fake()->boolean(60)
                ? fake()->dateTimeBetween($borrowedAt, 'now')
                : null,
        ];
    }
}
