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
                'title' => 'Harry Potter',
                'description' => 'A young wizard\'s adventure',
                'author_id' => 1,
            ],
            [
                'title' => 'Game of Thrones',
                'description' => 'Epic fantasy series',
                'author_id' => 2,
            ],
            [
                'title' => 'The Shining',
                'description' => 'A horror classic',
                'author_id' => 3,
            ],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}