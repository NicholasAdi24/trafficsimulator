<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Hazard Test</title>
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
            overflow-y: auto;
            color: white;
        }


        /* Container */
        .register-container {
            position: relative;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            align-items: center;
            padding-top: 1px;
            z-index: 10;
        }
        .register-container img.logo {
            width: 400px ;   /* atur sesuai selera */
            max-width: none ;
            height: auto;
        }

        /* Card */
        .register-card {
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.25);
            padding: 35px;
            border-radius: 20px;
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            width: 400px;
            text-align: left;
            box-shadow: 0 12px 32px rgba(0,0,0,0.4);
            animation: fadeInUp 1.2s ease;
        }
        

        .register-card h2 {
            text-align: center;
            margin-bottom: 25px;
            font-size: 1.7rem;
            color: #fff;
            letter-spacing: 1px;
        }

        /* Input */
        .register-card input {
            width: 100%;
            padding: 12px 15px;
            margin-top: 6px;
            margin-bottom: 18px;
            border-radius: 10px;
            border: none;
            outline: none;
            background: rgba(255, 255, 255, 0.85);
            color: #333;
            transition: all 0.3s ease;
        }

        .register-card input:focus {
            background: #fff;
            box-shadow: 0 0 0 3px rgba(52,152,219,0.4);
        }

        /* Tombol */
        .register-card button {
            width: 100%;
            padding: 14px;
            border-radius: 30px;
            border: none;
            background: linear-gradient(135deg, #3498db, #2ecc71);
            color: white;
            font-weight: bold;
            font-size: 1rem;
            cursor: pointer;
            transition: 0.3s;
        }

        .register-card button:hover {
            opacity: 0.95;
            transform: translateY(-2px);
        }

        /* Link */
        .register-card .extra-links {
            margin-top: 20px;
            text-align: center;
        }

        .register-card .extra-links a {
            font-size: 0.9rem;
            color: #eee;
            text-decoration: none;
            transition: 0.3s;
        }

        .register-card .extra-links a:hover {
            color: #fff;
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

    <div class="register-container">
        
            <img src="{{ asset('images/logo2.png') }}" alt="Logo TrafficSim" class="logo">

        

        <div class="register-card">

            {{-- Tampilkan error kalau ada --}}
            @if ($errors->any())
                <div style="background: rgba(255,0,0,0.1); border: 1px solid #e74c3c; color: #fff; padding: 10px; border-radius: 8px; margin-bottom: 15px;">
                    <ul style="margin: 0; padding-left: 20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif


            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Name -->
                <label for="name">Name</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus>

                <!-- Email -->
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required>

                <!-- Password -->
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required>

                <!-- Confirm Password -->
                <label for="password_confirmation">Confirm Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required>


                <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                <select name="jenis_kelamin" id="jenis_kelamin" class="form-control" required>
                    <option value="">-- Pilih --</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>

                <label for="usia" class="form-label">Usia</label>
                <input type="number" name="usia" id="usia" class="form-control" required>

                <label for="pengalaman_mengemudi" class="form-label">Pengalaman Mengemudi</label>
                <select name="pengalaman_mengemudi" id="pengalaman_mengemudi" class="form-control" required>
                    <option value="">-- Pilih --</option>
                    <option value="< 1 tahun">Kurang dari 1 tahun</option>
                    <option value="1-3 tahun">1 - 3 tahun</option>
                    <option value="3-5 tahun">3 - 5 tahun</option>
                    <option value="> 5 tahun">Lebih dari 5 tahun</option>
                </select>

                <label for="jumlah_kecelakaan" class="form-label">Berapa kali pernah mengalami kecelakaan saat mengemudi mobil?</label>
                <input type="number" name="jumlah_kecelakaan" id="jumlah_kecelakaan" class="form-control" min="0" required>

                <button type="submit">Register</button>

                <div class="extra-links">
                    <a href="{{ route('login') }}">Already registered?</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
