<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => 'password',
            ],
        );

        $books = [
            ['title' => 'The Laravel Way', 'author' => 'Taylor Otwell', 'copies_available' => 5],
            ['title' => 'Clean Code', 'author' => 'Robert C. Martin', 'copies_available' => 5],
            ['title' => 'The Pragmatic Programmer', 'author' => 'Andrew Hunt', 'copies_available' => 4],
            ['title' => 'Design Patterns', 'author' => 'Erich Gamma', 'copies_available' => 3],
            ['title' => 'Refactoring', 'author' => 'Martin Fowler', 'copies_available' => 4],
            ['title' => 'The Mythical Man-Month', 'author' => 'Frederick P. Brooks Jr.', 'copies_available' => 3],
            ['title' => 'Code Complete', 'author' => 'Steve McConnell', 'copies_available' => 4],
            ['title' => 'Introduction to Algorithms', 'author' => 'Thomas H. Cormen', 'copies_available' => 2],
            ['title' => 'The Art of Computer Programming', 'author' => 'Donald E. Knuth', 'copies_available' => 2],
            ['title' => 'Structure and Interpretation of Computer Programs', 'author' => 'Harold Abelson', 'copies_available' => 3],
        ];

        foreach ($books as $book) {
            Book::updateOrCreate(
                ['title' => $book['title']],
                [
                    'author' => $book['author'],
                    'copies_available' => $book['copies_available'],
                ],
            );
        }

        $borrowings = [
            [
                'book_title' => 'The Pragmatic Programmer',
                'borrower_name' => 'Alice Johnson',
                'id_number' => 'ID-10001',
                'borrowed_at' => now()->subDays(10),
                'due_date' => now()->addDays(4),
                'returned_at' => null,
            ],
            [
                'book_title' => 'Refactoring',
                'borrower_name' => 'Bob Santos',
                'id_number' => 'ID-10002',
                'borrowed_at' => now()->subDays(20),
                'due_date' => now()->subDays(6),
                'returned_at' => null,
            ],
            [
                'book_title' => 'Clean Code',
                'borrower_name' => 'Carol Reyes',
                'id_number' => 'ID-10003',
                'borrowed_at' => now()->subDays(30),
                'due_date' => now()->subDays(16),
                'returned_at' => now()->subDays(10),
            ],
        ];

        foreach ($borrowings as $borrowing) {
            $book = Book::query()
                ->where('title', $borrowing['book_title'])
                ->firstOrFail();

            Borrowing::updateOrCreate(
                ['id_number' => $borrowing['id_number']],
                [
                    'book_id' => $book->id,
                    'borrower_name' => $borrowing['borrower_name'],
                    'borrowed_at' => $borrowing['borrowed_at'],
                    'due_date' => $borrowing['due_date'],
                    'returned_at' => $borrowing['returned_at'],
                ],
            );
        }
    }
}
