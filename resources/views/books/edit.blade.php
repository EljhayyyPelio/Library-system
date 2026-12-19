@extends('layouts.app')
@section('title', 'Edit ' . $book->title)
@section('content')
    <div class="page-head">
        <div>
            <h1>Edit a Book</h1>
            <p>Update the details for “{{ $book->title }}”.</p>
        </div>
    </div>
    <div class="card form-card">
        <form method="POST" action="{{ route('books.update', $book) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('books._form')
            <div class="actions">
                <button type="submit" class="btn-primary-grad">Update book</button>
                <a href="{{ route('books.index') }}" role="button" class="btn-outline">Cancel</a>
            </div>
        </form>
    </div>
@endsection
