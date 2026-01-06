@extends('dashboard.layouts.app')

@section('content')
    <div class="login-container">
        <div class="login-box">
            <div class="logo">
                <div class="logo-text">
                    <h2>Team Alulur Tinigom</h2>
                    <p>MADE BY: KENT</p>
                </div>
            </div>
            @if ($errors->any())
                <div class="error-message">{{ $errors->first() }}</div>
            @endif
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required placeholder="Enter username">
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required placeholder="Enter password">
                </div>
                <button type="submit" class="btn login-btn">Login</button>
            </form>
        </div>
        <div class="backButton">
            <a href="{{ route('dashboard') }}">Go Back</a>
        </div>
    </div>
@endsection