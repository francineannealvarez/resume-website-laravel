<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login Form</title>
    <!-- Font Awesome for eye icons (CDN) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Your CSS -->
    <link rel="stylesheet" href="{{ asset('css/styles_login.css') }}">
</head>
<body>
    <div class="container">
        <h2>Login Form</h2>

        <!-- Laravel login form -->
        <form method="POST" action="{{ route('login.post') }}" class="{{ $errors->any() ? 'shake' : '' }}">
            @csrf <!-- CSRF token -->

            <!-- Username -->
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" placeholder="Enter username" 
                   value="{{ old('username') }}" autocomplete="username" required>

            <!-- Password -->
            <label for="password">Password:</label>
            <div class="password-wrapper">
                <input type="password" id="password" name="password" placeholder="Enter password" 
                       autocomplete="current-password" required>
                <button type="button" class="toggle-password" aria-label="Show password" title="Show/hide password">
                    <i id="eyeIcon" class="fa-solid fa-eye-slash" aria-hidden="true"></i>
                </button>
            </div>
            <small class="password-hint">Password must be at least 8 characters long.</small>

            <!-- Submit button -->
            <button type="submit">Login</button>
        </form>

        <!-- Validation error messages -->
        @if ($errors->any())
            <div class="message error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Login-specific error -->
        @if ($errors->has('login_error'))
            <div class="message error">
                <p>{{ $errors->first('login_error') }}</p>
            </div>
        @endif

        <!-- Status message -->
        @if (session('status'))
            <div class="message success">
                {{ session('status') }}
            </div>
        @endif
    </div>

    <!-- JS -->
    <script src="{{ asset('js/script_login.js') }}" defer></script>
</body>
</html>
