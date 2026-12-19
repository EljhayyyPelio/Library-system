@extends('layouts.app')
@section('title', 'Sign in')
@section('content')
    <div class="auth-wrap">
        <div class="card">
            <h1>Welcome back 👋</h1>
            <p class="sub">Sign in to manage the library.</p>
            <form method="POST" action="{{ route('login.store') }}">
                @csrf
                <label>Email
                    <input type="email" name="email" value="{{ old('email') }}" autofocus
                        @error('email') aria-invalid="true" @enderror>
                </label>
                @error('email')
                    <small class="error">{{ $message }}</small>
                @enderror
                <label>Password
                    <input type="password" name="password">
                </label>
                <button type="submit">Sign in</button>
            </form>
            <p class="muted" style="margin:1rem 0 0;text-align:center">
                New here? <a href="{{ route('register') }}">Create an account</a>
            </p>
        </div>
    </div>
@endsection
