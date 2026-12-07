<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ThreatLens</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>

<div class="auth-container">

    <div class="auth-brand">
        <a href="{{ route('home') }}">
            <span>✦</span> ThreatLens
        </a>
        <p>SECURE YOUR DIGITAL WORLD</p>
    </div>

    <div class="auth-card">

        <div class="auth-icon">✦</div>

        <div class="auth-heading">
            <span>WELCOME BACK</span>
            <h1>Sign In</h1>
            <p>Access your ThreatLens security dashboard.</p>
        </div>

        @if ($errors->any())
            <div class="alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email">Email Address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                >
            </div>

            <button type="submit" class="auth-button">
                Sign In to ThreatLens ↗
            </button>
        </form>

        <div class="auth-footer">
            Don't have an account?
            <a href="{{ route('register') }}">Create Account</a>
        </div>

    </div>

    <div class="auth-bottom">
        © 2026 ThreatLens. All rights reserved.
    </div>

</div>

</body>
</html>
