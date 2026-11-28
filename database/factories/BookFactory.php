<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Book>
 */
class BookFactory extends Factory
{
    // Each entry: title, author, category
    protected static array $books = [
        ['Noli Me Tangere', 'Jose Rizal', 'Fiction'],
        ['El Filibusterismo', 'Jose Rizal', 'Fiction'],
        ['Ibong Adarna', 'Anonymous', 'Fiction'],
        ['Florante at Laura', 'Francisco Balagtas', 'Fiction'],
        ['Dekada \'70', 'Lualhati Bautista', 'Fiction'],
        ['Bata, Bata... Pa\'no Ka Ginawa?', 'Lualhati Bautista', 'Fiction'],
        ['Mga Ibong Mandaragit', 'Amado V. Hernandez', 'Fiction'],
        ['Banaag at Sikat', 'Lope K. Santos', 'Fiction'],
        ['Ang Kuwento ni Mabuti', 'Genoveva Edroza-Matute', 'Fiction'],
        ['Philippine History', 'Teodoro Agoncillo', 'History'],
        ['The Pigafetta Account', 'Antonio Pigafetta', 'History'],
        ['Harry Potter and the Sorcerer\'s Stone', 'J.K. Rowling', 'Fiction'],
        ['The Hobbit', 'J.R.R. Tolkien', 'Fiction'],
        ['To Kill a Mockingbird', 'Harper Lee', 'Fiction'],
        ['A Brief History of Time', 'Stephen Hawking', 'Science'],
        ['Cosmos', 'Carl Sagan', 'Science'],
        ['Clean Code', 'Robert C. Martin', 'IT'],
        ['The Pragmatic Programmer', 'Andrew Hunt', 'IT'],
        ['Introduction to Algorithms', 'Thomas H. Cormen', 'IT'],
        ['Calculus', 'James Stewart', 'Math'],
    ];

    protected static int $index = 0;

    public function definition(): array
    {
        $book = static::$books[static::$index % count(static::$books)];
        static::$index++;

        return [
            'title' => $book[0],
            'author' => $book[1],
            'isbn' => fake()->unique()->isbn13(),
            'category' => $book[2],
            'copies_available' => fake()->numberBetween(3, 8),
        ];
    }
}