@extends('layouts.app')
@section('title', 'Books')
@section('content')
    @php
        $isAdmin = auth()->user()->isAdmin();
        $excluded = collect(request('exclude', []))->map(fn ($id) => (int) $id);
        $sortLabels = collect(\App\Models\Book::SORTS)->map(fn ($s) => $s[0]);
    @endphp

    <div class="page-head">
        <div>
            <h1>Books</h1>
            <p>Browse, search and filter the whole collection.</p>
        </div>
        <div class="actions">
            <a href="{{ route('books.export', request()->query()) }}" role="button" class="btn-outline btn-sm">⬇ Export CSV</a>
            <a href="{{ route('books.create') }}" role="button" class="btn-primary-grad">＋ Add book</a>
        </div>
    </div>

    {{-- quick category pills --}}
    <div class="pillbar">
        <a class="pill {{ ! request('category') ? 'on' : '' }}"
            href="{{ request()->fullUrlWithQuery(['category' => null, 'page' => null]) }}">All</a>
        @foreach ($categories as $category)
            <a class="pill {{ request('category') == $category->id ? 'on' : '' }}"
                href="{{ request()->fullUrlWithQuery(['category' => $category->id, 'page' => null]) }}">
                {{ $category->name }}<small>{{ $category->books_count }}</small>
            </a>
        @endforeach
    </div>

    {{-- filter panel --}}
    <div class="card filter-bar">
        <form method="GET" action="{{ route('books.index') }}">
            <input type="hidden" name="view" value="{{ $view }}">
            <div class="filter-grid">
                <label>Search
                    <input type="search" name="search" value="{{ request('search') }}" placeholder="Title or author…">
                </label>
                <label>Show only category
                    <select name="category">
                        <option value="">All categories</option>
                        <option value="none" @selected(request('category') === 'none')>Uncategorized</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(request('category') == $category->id)>
                                {{ $category->name }} ({{ $category->books_count }})
                            </option>
                        @endforeach
                    </select>
                </label>
                <label>Sort by
                    <select name="sort">
                        @foreach ($sortLabels as $key => $label)
                            <option value="{{ $key }}" @selected(request('sort', 'title') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <label>Cover photo
                    <select name="cover">
                        <option value="">Any</option>
                        <option value="with" @selected(request('cover') === 'with')>Has a cover</option>
                        <option value="without" @selected(request('cover') === 'without')>No cover yet</option>
                    </select>
                </label>
            </div>
            <div class="filter-grid2">
                <label>Year from
                    <input type="number" name="year_from" value="{{ request('year_from') }}" placeholder="e.g. 1900">
                </label>
                <label>Year to
                    <input type="number" name="year_to" value="{{ request('year_to') }}" placeholder="e.g. 2026">
                </label>
                <div style="grid-column: span 2">
                    <label style="margin-bottom:0">Hide categories</label>
                    <details class="hide-box" @if ($excluded->isNotEmpty()) open @endif>
                        <summary>
                            {{ $excluded->isEmpty() ? 'Choose categories to filter out' : $excluded->count() . ' hidden' }}
                        </summary>
                        <div class="checks">
                            @foreach ($categories as $category)
                                <label>
                                    <input type="checkbox" name="exclude[]" value="{{ $category->id }}"
                                        @checked($excluded->contains($category->id))>
                                    {{ $category->name }}
                                </label>
                            @endforeach
                        </div>
                    </details>
                </div>
            </div>
            <div class="filter-actions">
                <p class="results-line">
                    Showing <strong>{{ $books->firstItem() ?? 0 }}–{{ $books->lastItem() ?? 0 }}</strong>
                    of <strong>{{ $books->total() }}</strong> books
                </p>
                <div class="actions">
                    @if ($activeFilters)
                        <a href="{{ route('books.index', ['view' => $view]) }}" role="button" class="btn-outline btn-sm">✕ Clear filters</a>
                    @endif
                    <button type="submit" class="btn-primary-grad btn-sm">Apply filters</button>
                </div>
            </div>
        </form>
    </div>

    {{-- active filter chips + view toggle --}}
    <div style="display:flex;justify-content:space-between;align-items:start;gap:1rem;flex-wrap:wrap">
        <div class="chips">
            @if (request('search'))
                <span class="chip">“{{ request('search') }}”
                    <a href="{{ request()->fullUrlWithQuery(['search' => null, 'page' => null]) }}">✕</a></span>
            @endif
            @if (request('category'))
                <span class="chip">Only:
                    {{ request('category') === 'none' ? 'Uncategorized' : ($categories->firstWhere('id', request('category'))->name ?? '—') }}
                    <a href="{{ request()->fullUrlWithQuery(['category' => null, 'page' => null]) }}">✕</a></span>
            @endif
            @foreach ($categories->whereIn('id', $excluded->all()) as $category)
                <span class="chip">Hiding {{ $category->name }}
                    <a href="{{ request()->fullUrlWithQuery(['exclude' => $excluded->reject(fn ($id) => $id === $category->id)->values()->all(), 'page' => null]) }}">✕</a></span>
            @endforeach
            @if (request('year_from') || request('year_to'))
                <span class="chip">Year {{ request('year_from') ?: '…' }} – {{ request('year_to') ?: '…' }}
                    <a href="{{ request()->fullUrlWithQuery(['year_from' => null, 'year_to' => null, 'page' => null]) }}">✕</a></span>
            @endif
            @if (request('cover'))
                <span class="chip">{{ request('cover') === 'with' ? 'Has cover' : 'No cover' }}
                    <a href="{{ request()->fullUrlWithQuery(['cover' => null, 'page' => null]) }}">✕</a></span>
            @endif
        </div>
        <div class="view-toggle">
            <a class="{{ $view === 'grid' ? 'on' : '' }}" href="{{ request()->fullUrlWithQuery(['view' => 'grid']) }}">▦ Grid</a>
            <a class="{{ $view === 'table' ? 'on' : '' }}" href="{{ request()->fullUrlWithQuery(['view' => 'table']) }}">☰ Table</a>
        </div>
    </div>

    @if ($books->isEmpty())
        <div class="card empty">
            <span class="emoji-big">🔍</span>
            <h3>No books match these filters</h3>
            <p class="muted">Try removing a filter or searching for something else.</p>
            <a href="{{ route('books.index') }}" role="button" class="btn-primary-grad">Reset everything</a>
        </div>
    @elseif ($view === 'grid')
        <div class="book-grid">
            @foreach ($books as $book)
                <article class="book-card">
                    <a href="{{ route('books.show', $book) }}"><x-book-cover :book="$book" /></a>
                    <div class="body">
                        <span class="tag {{ $book->category ? '' : 'none' }}">{{ $book->category->name ?? 'Uncategorized' }}</span>
                        <h3><a href="{{ route('books.show', $book) }}">{{ $book->title }}</a></h3>
                        <p class="by">{{ $book->author }}{{ $book->year ? ' · ' . $book->year : '' }}</p>
                        <div class="foot">
                            <div class="row-actions">
                                <a href="{{ route('books.edit', $book) }}" class="icon-btn" role="button">Edit</a>
                                @if ($isAdmin)
                                    <form method="POST" action="{{ route('books.destroy', $book) }}"
                                        onsubmit="return confirm('Delete “{{ addslashes($book->title) }}”?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="icon-btn del">Delete</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @else
        <div class="card table-card">
            <table>
                <thead>
                    <tr>
                        <th>Book</th>
                        <th>Author</th>
                        <th>Category</th>
                        <th>Year</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($books as $book)
                        <tr>
                            <td>
                                <div class="title-cell">
                                    <x-book-cover :book="$book" size="sm" />
                                    <a href="{{ route('books.show', $book) }}">{{ $book->title }}</a>
                                </div>
                            </td>
                            <td>{{ $book->author }}</td>
                            <td><span class="tag {{ $book->category ? '' : 'none' }}">{{ $book->category->name ?? 'Uncategorized' }}</span></td>
                            <td>{{ $book->year }}</td>
                            <td>
                                <div class="row-actions" style="justify-content:flex-end">
                                    <a href="{{ route('books.edit', $book) }}" class="icon-btn" role="button">Edit</a>
                                    @if ($isAdmin)
                                        <form method="POST" action="{{ route('books.destroy', $book) }}"
                                            onsubmit="return confirm('Delete “{{ addslashes($book->title) }}”?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="icon-btn del">Delete</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    {{ $books->links('vendor.pagination.pico') }}
@endsection
