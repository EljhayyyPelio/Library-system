@extends('layouts.app')
@section('title', $book->title)
@section('content')
    <p><a href="{{ route('books.index') }}" class="muted">← Back to books</a></p>

    <div class="detail">
        <x-book-cover :book="$book" size="lg" />
        <div>
            <span class="tag {{ $book->category ? '' : 'none' }}">{{ $book->category->name ?? 'Uncategorized' }}</span>
            <h1>{{ $book->title }}</h1>
            <p class="muted" style="font-size:1.1rem">by {{ $book->author }}</p>

            <div class="facts">
                <div><small>Year</small><b>{{ $book->year ?? '—' }}</b></div>
                <div><small>Category</small><b>{{ $book->category->name ?? '—' }}</b></div>
                <div><small>Added</small><b>{{ $book->created_at->format('M d, Y') }}</b></div>
            </div>

            <div class="actions">
                <a href="{{ route('books.edit', $book) }}" role="button" class="btn-primary-grad">Edit this book</a>
                @if (auth()->user()->isAdmin())
                    <form method="POST" action="{{ route('books.destroy', $book) }}"
                        onsubmit="return confirm('Delete this book?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger">Delete</button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    @if ($related->isNotEmpty())
        <h3 style="margin-top:2.5rem">More in {{ $book->category->name }}</h3>
        <div class="book-grid">
            @foreach ($related as $item)
                <article class="book-card">
                    <a href="{{ route('books.show', $item) }}"><x-book-cover :book="$item" /></a>
                    <div class="body">
                        <h3><a href="{{ route('books.show', $item) }}">{{ $item->title }}</a></h3>
                        <p class="by">{{ $item->author }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
@endsection
