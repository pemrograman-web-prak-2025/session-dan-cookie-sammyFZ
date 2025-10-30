<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <div class="auth-container">
        
        <h1>Login</h1> 

        <form action="{{ route('login') }}" method="post">
            @csrf
            <div class="input-group">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required>
            </div>
            <div class="input-group">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required>
            </div>
            
            <!-- === TAMBAHAN CHECKBOX 'REMEMBER ME' === -->
            <div class="input-group" style="flex-direction: row; align-items: center;">
                <input id="remember" type="checkbox" name="remember">
                <label for="remember" style="margin-left: 8px; margin-bottom: 0;">Ingat Saya</label>
            </div>
            <!-- === AKHIR TAMBAHAN === -->

            @if ($errors->any())
                <div class="error-container">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
    
            <button type="submit">Login</button>
            
            <p class="auth-link">
                Don't have an account? <a href="{{ route('register') }}">Click here</a>
            </p>
        </form>
    </div>
</body>
</html>
