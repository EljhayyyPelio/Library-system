<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

/**
 * Gives every book that has no cover one of the 16 sample covers.
 * Safe to run on an existing database:  php artisan db:seed --class=CoverSeeder
 */
class CoverSeeder extends Seeder
{
    public function run(): void
    {
        Book::whereNull('cover')->each(function (Book $book) {
            $book->update([
                'cover' => sprintf('images/covers/cover-%02d.svg', ($book->id % 16) + 1),
            ]);
        });
    }
}
