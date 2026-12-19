@extends('layouts.app')
@section('title', 'Categories')
@section('content')
    @php $isAdmin = auth()->user()->isAdmin(); @endphp
    <div class="page-head">
        <div>
            <h1>Categories</h1>
            <p>Click a category to see its books.</p>
        </div>
    </div>

    <div class="cat-grid">
        @foreach ($categories as $category)
            <div class="card cat-card">
                <span class="count">{{ $category->books_count }}</span>
                <span class="name">{{ $category->name }}</span>
                <span class="muted">{{ \Illuminate\Support\Str::plural('book', $category->books_count) }}</span>
                <div class="foot">
                    <a href="{{ route('books.index', ['category' => $category->id]) }}">View books →</a>
                    @if ($isAdmin)
                        <form method="POST" action="{{ route('categories.destroy', $category) }}" style="margin:0"
                            onsubmit="return confirm('Delete {{ addslashes($category->name) }}? Its books will become uncategorized.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="icon-btn del btn-sm" style="margin:0;width:auto">Delete</button>
                        </form>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    @if ($isAdmin)
        <div class="card form-card">
            <header>Add a new category</header>
            <form method="POST" action="{{ route('categories.store') }}" class="inline-form">
                @csrf
                <input type="text" name="name" placeholder="e.g. Mystery" value="{{ old('name') }}" required
                    @error('name') aria-invalid="true" @enderror>
                <button type="submit" class="btn-primary-grad">Add</button>
            </form>
            @error('name')
                <small class="error" style="margin-top:.6rem">{{ $message }}</small>
            @enderror
        </div>
    @endif
@endsection
