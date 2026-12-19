<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /** Read and clean up every filter coming from the query string. */
    private function filters(Request $request): array
    {
        return $request->validate([
            'search'    => 'nullable|string|max:100',
            'category'  => 'nullable|string|max:10',
            'exclude'   => 'nullable|array',
            'exclude.*' => 'integer',
            'year_from' => 'nullable|integer|min:0|max:3000',
            'year_to'   => 'nullable|integer|min:0|max:3000',
            'cover'     => 'nullable|in:with,without',
            'sort'      => 'nullable|string',
            'view'      => 'nullable|in:grid,table',
        ]);
    }

    public function index(Request $request)
    {
        $filters = $this->filters($request);

        $books = Book::with('category')
            ->filter($filters)
            ->sortBy($filters['sort'] ?? null)
            ->paginate(12)
            ->withQueryString();

        $categories = Category::withCount('books')->orderBy('name')->get();
        $view = $filters['view'] ?? 'grid';

        // how many filters are switched on (drives the "Clear" button)
        $activeFilters = collect($filters)->except(['sort', 'view'])->filter()->count();

        return view('books.index', compact('books', 'categories', 'view', 'activeFilters'));
    }

    /** Download whatever the current filters show as a CSV (opens in Excel). */
    public function export(Request $request)
    {
        $filters = $this->filters($request);
        $books = Book::with('category')
            ->filter($filters)
            ->sortBy($filters['sort'] ?? null)
            ->get();

        return response()->streamDownload(function () use ($books) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel reads accents correctly
            fputcsv($out, ['ID', 'Title', 'Author', 'Year', 'Category']);
            foreach ($books as $book) {
                fputcsv($out, [
                    $book->id,
                    $book->title,
                    $book->author,
                    $book->year,
                    $book->category?->name ?? 'Uncategorized',
                ]);
            }
            fclose($out);
        }, 'books-' . now()->format('Y-m-d') . '.csv', ['Content-Type' => 'text/csv']);
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('books.create', compact('categories'));
    }

    public function store(StoreBookRequest $request)
    {
        $data = $request->validated();
        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }
        Book::create($data);

        return redirect()->route('books.index')
            ->with('success', 'Book added.');
    }

    public function show(Book $book)
    {
        $book->load('category');

        // "More in this category" suggestions
        $related = $book->category_id
            ? Book::where('category_id', $book->category_id)
                ->whereKeyNot($book->id)
                ->inRandomOrder()
                ->limit(4)
                ->get()
            : collect();

        return view('books.show', compact('book', 'related'));
    }

    public function edit(Book $book)
    {
        $categories = Category::orderBy('name')->get();
        return view('books.edit', compact('book', 'categories'));
    }

    public function update(StoreBookRequest $request, Book $book)
    {
        $data = $request->validated();
        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        } else {
            unset($data['cover']);    // no new photo: keep the old one
        }
        $book->update($data);

        return redirect()->route('books.index')
            ->with('success', 'Book updated.');
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('books.index')
            ->with('success', 'Book deleted.');
    }
}
