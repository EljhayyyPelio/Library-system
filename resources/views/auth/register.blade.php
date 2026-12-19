@extends('layouts.app')
@section('title', 'Register')
@section('content')
    <div class="auth-wrap">
        <div class="card">
            <h1>Create an account ✨</h1>
            <p class="sub">It only takes a few seconds.</p>
            <form method="POST" action="{{ route('register.store') }}">
                @csrf
                <label>Name <input type="text" name="name" value="{{ old('name') }}"></label>
                @error('name')
                    <small class="error">{{ $message }}</small>
                @enderror
                <label>Email <input type="email" name="email" value="{{ old('email') }}"></label>
                @error('email')
                    <small class="error">{{ $message }}</small>
                @enderror
                <label>Password <input type="password" name="password"></label>
                @error('password')
                    <small class="error">{{ $message }}</small>
                @enderror
                <label>Type it again <input type="password" name="password_confirmation"></label>
                <button type="submit">Create account</button>
            </form>
            <p class="muted" style="margin:1rem 0 0;text-align:center">
                Already registered? <a href="{{ route('login') }}">Sign in</a>
            </p>
        </div>
    </div>
@endsection
