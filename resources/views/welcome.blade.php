<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hazard Test</title>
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
        .welcome-container {
            position: relative;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            z-index: 10;
        }
.welcome-container img.logo {
    width: 400px !important;   /* atur sesuai selera */
    max-width: none !important;
    height: auto !important;
}

        .welcome-buttons {
            margin-top: 20px;
        }
        .welcome-buttons a {
            margin: 0 10px;
            padding: 10px 25px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }
        .btn-login {
            background: #3498db;
            color: white;
        }
        .btn-register {
            background: #2ecc71;
            color: white;
        }
        .welcome-buttons a:hover {
            opacity: 0.8;
            transform: translateY(-3px);
        }

        @keyframes fadeInDown {
            0% { opacity: 0; transform: translateY(-50px); }
            100% { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div id="stars"></div>
    <div id="stars2"></div>
    <div id="stars3"></div>

    <div class="welcome-container">

           <img src="{{ asset('images/logo2.png') }}" alt="Logo TrafficSim" class="logo">




        <h1>SELAMAT DATANG</h1>
        <p>Latihan deteksi ancaman dalam simulasi lalu lintas</p>
        <div class="welcome-buttons">
            <a href="{{ route('login') }}" class="btn-login">Login</a>
            <a href="{{ route('register') }}" class="btn-register">Register</a>
        </div>
    </div>
</body>
</html>
