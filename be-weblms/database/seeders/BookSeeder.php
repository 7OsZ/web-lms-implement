<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $books = [

            [
                'title' => 'Clean Code',

                'author' => 'Robert C. Martin',

                'publisher' => 'MIT Press',

                'year' => 2010,

                'category_id' => 1,

                'description' => 'A Handbook of Agile Software Craftsmanship',

                'stock_total' => 5,

                'stock_available' => 5,
            ],

            [
                'title' => 'Atomic Habits',

                'author' => 'James Clear',

                'publisher' => 'Avery',

                'year' => 2018,

                'category_id' => 1,

                'description' => 'An Easy & Proven Way to Build Good Habits & Break Bad Ones',

                'stock_total' => 3,

                'stock_available' => 3,
            ],

            [
                'title' => 'Deadly Sins',

                'author' => 'Watson',

                'publisher' => 'UAI',

                'year' => 2010,

                'category_id' => 1,

                'description' => 'Breaking bad lezatos',

                'stock_total' => 2,

                'stock_available' => 2,
            ],
        ];

        foreach ($books as $book) {

            Book::create($book);
        }
    }
}
