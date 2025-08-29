<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookCategorySeeder extends Seeder
{
    public function run()
    {
        $bookCategories = [
            ['book_id' => 1, 'category_id' => [1, 2]], // Harry Potter: Fiction, Fantasy
            ['book_id' => 2, 'category_id' => [1, 2]], // Game of Thrones: Fiction, Fantasy
            ['book_id' => 3, 'category_id' => [1, 3]], // The Shining: Fiction, Horror
        ];

        foreach ($bookCategories as $bookCategory) {
            $book = Book::find($bookCategory['book_id']);
            $book->categories()->attach($bookCategory['category_id']);
        }
    }
}