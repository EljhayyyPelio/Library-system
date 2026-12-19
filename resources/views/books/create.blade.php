@extends('layouts.app')
@section('title', 'Add a Book')
@section('content')
    <div class="page-head">
        <div>
            <h1>Add a Book</h1>
            <p>Fill in the details below.</p>
        </div>
    </div>
    <div class="card form-card">
        <form method="POST" action="{{ route('books.store') }}" enctype="multipart/form-data">
            @csrf
            @include('books._form')
            <div class="actions">
                <button type="submit" class="btn-primary-grad">Save book</button>
                <a href="{{ route('books.index') }}" role="button" class="btn-outline">Cancel</a>
            </div>
        </form>
    </div>
@endsection
