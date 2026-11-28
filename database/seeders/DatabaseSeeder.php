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
    
    $books = Book::factory(15)->create();

    // 4 returned (copies already back, no change needed)
    for ($i = 0; $i < 4; $i++) {
        Borrowing::factory()->returned()->create(['book_id' => $books[$i]->id]);
    }
    // 3 currently borrowed
    for ($i = 4; $i < 7; $i++) {
        Borrowing::factory()->create(['book_id' => $books[$i]->id]);
        $books[$i]->decrement('copies_available');
    }
    // 3 overdue
    for ($i = 7; $i < 10; $i++) {
        Borrowing::factory()->overdue()->create(['book_id' => $books[$i]->id]);
        $books[$i]->decrement('copies_available');
    }
}
    }

