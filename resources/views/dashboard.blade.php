@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
    <div class="page-head">
        <div>
            <h1>Hello, {{ explode(' ', auth()->user()->name)[0] }} 👋</h1>
            <p>Here's what's happening in the library today.</p>
        </div>
        <div class="actions">
            <a href="{{ route('books.create') }}" role="button" class="btn-primary-grad">＋ Add book</a>
            <a href="{{ route('books.export') }}" role="button" class="btn-outline">⬇ Export CSV</a>
        </div>
    </div>

    <section class="stat-grid">
        <div class="card stat">
            <div class="icon">📚</div>
            <div class="value">{{ number_format($stats['books']) }}</div>
            <div class="label">Total books</div>
        </div>
        <div class="card stat c2">
            <div class="icon">🏷️</div>
            <div class="value">{{ $stats['categories'] }}</div>
            <div class="label">Categories</div>
        </div>
        <div class="card stat c3">
            <div class="icon">🆕</div>
            <div class="value">{{ $stats['added_week'] }}</div>
            <div class="label">Added this week</div>
        </div>
        <div class="card stat c4">
            <div class="icon">👥</div>
            <div class="value">{{ $stats['users'] }}</div>
            <div class="label">Library users</div>
        </div>
    </section>

    <section class="dash-cols">
        <div class="card">
            <header>Books per category</header>
            @forelse ($byCategory as $category)
                <div class="bar-row">
                    <a href="{{ route('books.index', ['category' => $category->id]) }}">{{ $category->name }}</a>
                    <div class="bar-track">
                        <div class="bar-fill" style="width: {{ ($category->books_count / $maxCount) * 100 }}%"></div>
                    </div>
                    <span class="num">{{ $category->books_count }}</span>
                </div>
            @empty
                <p class="muted">No categories yet.</p>
            @endforelse
            @if ($stats['uncategorized'] > 0)
                <div class="bar-row">
                    <a href="{{ route('books.index', ['category' => 'none']) }}">Uncategorized</a>
                    <div class="bar-track">
                        <div class="bar-fill" style="width: {{ ($stats['uncategorized'] / $maxCount) * 100 }}%; background: #94a3b8"></div>
                    </div>
                    <span class="num">{{ $stats['uncategorized'] }}</span>
                </div>
            @endif
        </div>

        <div class="card">
            <header>Books by decade</header>
            @if ($byDecade->isEmpty())
                <p class="muted">No publication years recorded yet.</p>
            @else
                <div class="decade-chart">
                    @foreach ($byDecade as $decade => $count)
                        <div class="decade-col">
                            <b>{{ $count }}</b>
                            <div class="col" style="height: {{ max(6, ($count / $maxDecade) * 100) }}%"></div>
                            {{ $decade }}s
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="dash-cols">
        <div class="card">
            <header>Recently added</header>
            <ul class="mini-list">
                @forelse ($recent as $book)
                    <li>
                        <x-book-cover :book="$book" size="sm" />
                        <div style="flex:1;min-width:0">
                            <a href="{{ route('books.show', $book) }}">{{ $book->title }}</a>
                            <div class="meta">{{ $book->author }} · {{ $book->created_at->diffForHumans() }}</div>
                        </div>
                        <span class="tag {{ $book->category ? '' : 'none' }}">{{ $book->category->name ?? 'Uncategorized' }}</span>
                    </li>
                @empty
                    <li class="muted">No books yet.</li>
                @endforelse
            </ul>
        </div>

        <div class="card">
            <header>Quick actions &amp; to-do</header>
            <div class="quick">
                <a href="{{ route('books.create') }}">➕ New book</a>
                <a href="{{ route('categories.index') }}">🏷️ Categories</a>
                <a href="{{ route('books.index', ['view' => 'table']) }}">📋 Table view</a>
            </div>
            <ul class="mini-list" style="margin-top:1rem">
                <li>
                    <span>🖼️</span>
                    <a href="{{ route('books.index', ['cover' => 'without']) }}">{{ $stats['no_cover'] }} books need a cover</a>
                </li>
                <li>
                    <span>🏷️</span>
                    <a href="{{ route('books.index', ['category' => 'none']) }}">{{ $stats['uncategorized'] }} books need a category</a>
                </li>
            </ul>
        </div>
    </section>
@endsection
