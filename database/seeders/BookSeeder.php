<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $filipiniana = Category::where('name', 'Filipiniana')->value('id');

        Book::create([
            'title'       => 'Noli Me Tangere',
            'author'      => 'Jose Rizal',
            'year'        => 1887,
            'cover'       => 'images/covers/cover-03.svg',
            'category_id' => $filipiniana,
        ]);
        Book::create([
            'title'       => 'Florante at Laura',
            'author'      => 'Francisco Balagtas',
            'year'        => 1838,
            'cover'       => 'images/covers/cover-06.svg',
            'category_id' => $filipiniana,
        ]);
    }
}
