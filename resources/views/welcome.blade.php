@extends('layouts.app')
@section('title', 'Welcome')
@section('content')
    <section class="hero">
        <h1>Your library, beautifully organised.</h1>
        <p>Browse the collection, filter by category, track what's new and manage every book from one clean dashboard.</p>
        <div class="actions">
            <a href="{{ route('login') }}" role="button">Sign in</a>
            <a href="{{ route('register') }}" role="button" class="secondary">Create an account</a>
        </div>
    </section>

    <section class="features">
        <div class="card"><span class="emoji-big">📊</span>
            <h3>Dashboard</h3>
            <p>Live stats, books per category and recent additions at a glance.</p>
        </div>
        <div class="card"><span class="emoji-big">🔎</span>
            <h3>Smart filters</h3>
            <p>Filter by category, hide categories, set a year range and sort.</p>
        </div>
        <div class="card"><span class="emoji-big">🖼️</span>
            <h3>Grid &amp; table views</h3>
            <p>Switch between cover cards and a compact table.</p>
        </div>
        <div class="card"><span class="emoji-big">⬇️</span>
            <h3>CSV export</h3>
            <p>Download exactly what your filters show.</p>
        </div>
    </section>
@endsection
