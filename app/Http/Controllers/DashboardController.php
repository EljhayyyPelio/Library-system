<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'books'         => Book::count(),
            'categories'    => Category::count(),
            'users'         => User::count(),
            'uncategorized' => Book::whereNull('category_id')->count(),
            'no_cover'      => Book::whereNull('cover')->count(),
            'added_week'    => Book::where('created_at', '>=', now()->subDays(7))->count(),
        ];

        // books per category -> powers the bar chart
        $byCategory = Category::withCount('books')
            ->orderByDesc('books_count')
            ->orderBy('name')
            ->get();
        $maxCount = max(1, (int) $byCategory->max('books_count'));

        // books per decade (only books that have a year)
        $byDecade = Book::whereNotNull('year')
            ->get(['year'])
            ->groupBy(fn ($b) => intdiv($b->year, 10) * 10)
            ->map->count()
            ->sortKeysDesc()
            ->take(8)
            ->sortKeys();
        $maxDecade = max(1, (int) $byDecade->max());

        $recent = Book::with('category')->latest('id')->limit(6)->get();

        return view('dashboard', compact(
            'stats', 'byCategory', 'maxCount', 'byDecade', 'maxDecade', 'recent'
        ));
    }
}
