<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run()
    {
        $books = [
            [
                'title' => 'The Great Gatsby',
                'author' => 'F. Scott Fitzgerald',
                'isbn' => '978-0-7432-7356-5',
                'description' => 'A classic American novel set in the Jazz Age',
                'total_copies' => 5,
                'available_copies' => 5,
            ],
            [
                'title' => 'To Kill a Mockingbird',
                'author' => 'Harper Lee',
                'isbn' => '978-0-06-112008-4',
                'description' => 'A novel about racial injustice and childhood in the American South',
                'total_copies' => 3,
                'available_copies' => 3,
            ],
            [
                'title' => '1984',
                'author' => 'George Orwell',
                'isbn' => '978-0-452-28423-4',
                'description' => 'A dystopian social science fiction novel',
                'total_copies' => 4,
                'available_copies' => 4,
            ],
            [
                'title' => 'Pride and Prejudice',
                'author' => 'Jane Austen',
                'isbn' => '978-0-14-143951-8',
                'description' => 'A romantic novel of manners',
                'total_copies' => 2,
                'available_copies' => 2,
            ],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}