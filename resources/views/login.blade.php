<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>

<body>
    <div class="login-container">
        @if(session('success_message'))
        <div style="color: #ffee00; background: #3ffee0; padding: 10px; margin: 10px 0; font-weight: bold;">
            {{ session('success_message') }}
        </div>
        @endif

        @error('invalid_login')
        <div style="color: #ffee00; background: #3ffee0; padding: 10px; margin: 10px 0; font-weight: bold;">
            {{ $message }}
        </div>
        @enderror

        <h2>Login</h2>
        <form action="{{ route('login') }}" method="POST">
            @csrf {{-- ضروري جداً للحماية في لارافيل --}}

            <div class="input-group">
                <input type="email" name="email" placeholder="Email Address" value="{{ old('email') }}" required>
            </div>

            <div class="input-group">
                <input type="password" name="password" placeholder="Password" required>
            </div>

            <button type="submit" class="login-btn">Sign In</button>

            <div class="switch-link">
                Don't have an account? <a href="{{ route('register') }}">Create One</a>
            </div>
        </form>
    </div>
</body>

</html>