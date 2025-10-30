<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="auth-container">
        
        <h1>Register</h1>

        <form action="{{ route('register') }}" method="post">
            @csrf
            <div class="input-group"> 
                <label for="name">Name</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required>
            </div>
            <div class="input-group"> 
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required>
            </div>
            <div class="input-group"> 
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required>
            </div>
            <div class="input-group"> 
                <label for="password_confirmation">Confirm Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required>
            </div>
            
            @if ($errors->any())
                <div class="error-container">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <button type="submit">Register</button>

            <p class="auth-link">
                Already have an account? <a href="{{ route('login') }}">Click here</a>
            </p>
        </form>
    </div>
</body>
</html>