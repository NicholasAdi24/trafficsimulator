<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Hazard Test</title>
    @vite([
        
        'resources/js/app.js',
        'resources/sass/index.scss'
    ])

    <style>
        body, html {
            margin: 0;
            padding: 0;
            height: 100%;
            font-family: 'Poppins', sans-serif;
            overflow: hidden;
            color: white;
        }


        .login-card label {
            font-size: 0.9rem;
            color: #ddd;
        }

        .login-container img.logo {
            width: 200px ;   /* atur sesuai selera */
            max-width: none ;
            height: auto;
        }

        @keyframes fadeInDown {
            0% { opacity: 0; transform: translateY(-50px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeInUp {
            0% { opacity: 0; transform: translateY(50px); }
            100% { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div id="stars"></div>
    <div id="stars2"></div>
    <div id="stars3"></div>

    <div class="login-container">
        <img src="{{ asset('images/logo2.png') }}" alt="Logo TrafficSim" class="logo">

        

        <div class="login-card">
            <h2>Login</h2>
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>

                <label for="password">Password</label>
                <input id="password" type="password" name="password" required>

                <div style="margin-bottom: 15px;">
                    <label>
                        Remember Me
                        <input type="checkbox" name="remember">
                        
                    </label>
                </div>

                <button type="submit">Log In</button>

                <div class="extra-links">
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}">Forgot your password?</a>
                    @endif
                </div>
            </form>
        </div>
    </div>
</body>
</html>
