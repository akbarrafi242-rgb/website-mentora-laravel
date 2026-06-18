<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Mentora</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            display: flex;
            height: 100vh;
            overflow: hidden;
            background-color: #6383FA;
            font-family: 'Segoe UI', sans-serif;
        }

        /* ======== LEFT PANEL ======== */
        .left-panel {
            width: 50%;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 0 60px;
        }

        /* Lingkaran solid kiri atas */
        .circle-solid {
            position: absolute;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            background-color: rgba(140, 163, 255, 0.75);
            top: -80px;
            left: -60px;
            pointer-events: none;
        }

        /* Ring putih — ada jarak dengan lingkaran solid */
        .circle-ring-top {
            position: absolute;
            width: 360px;
            height: 360px;
            border-radius: 50%;
            border: 25px solid rgba(255, 255, 255, 0.85);
            top: -115px;
            left: -95px;
            pointer-events: none;
        }

        /* Logo area */
        .logo-area {
            position: relative;
            z-index: 10;
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 40px;
            margin-top: 90px;
        }

        .logo-area img {
            height: 55px;
            object-fit: contain;
            filter: brightness(0) invert(1);
        }

        .logo-area span {
            font-size: 1.5rem;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: -0.5px;
        }

        .left-heading {
            position: relative;
            z-index: 10;
            font-size: 5rem;
            font-weight: 800;
            color: #ffffff;
            line-height: 1.1;
            margin-bottom: 16px;
        }

        .left-subtitle {
            position: relative;
            z-index: 10;
            font-size: 1.05rem;
            color: rgba(255, 255, 255, 0.85);
            line-height: 1.6;
        }

        /* ======== RIGHT PANEL ======== */
        .right-panel {
            width: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 32px;
            position: relative;
            z-index: 1;
            background-color: #6383FA;
            /* overflow visible agar lingkaran bisa keluar batas panel */
            overflow: visible;
        }

        /* Lingkaran bawah — di dalam right-panel, absolute */
        .circle-outline-bottom {
            position: absolute;
            width: 420px;
            height: 420px;
            border-radius: 50%;
            border: 50px solid rgba(255, 255, 255, 0.45);
            bottom: -150px;
            left: -100px; /* negatif = keluar ke kiri, menyentuh/melewati card */
            pointer-events: none;
            z-index: 0;
        }

        .card {
            background: #ffffff;
            border-radius: 24px;
            padding: 40px 44px;
            width: 100%;
            max-width: 480px;
            min-height: 550px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            z-index: 2; /* di atas lingkaran */
        }

        .card h2 {
            font-size: 1.6rem;
            font-weight: 800;
            color: #1a1a2e;
            text-align: center;
            margin-bottom: 36px;
            letter-spacing: -0.3px;
        }

        /* Alert boxes */
        .alert-success {
            background: #dcfce7;
            color: #16a34a;
            padding: 10px 14px;
            border-radius: 12px;
            margin-bottom: 16px;
            font-size: 0.82rem;
        }

        .alert-error {
            background: #fee2e2;
            color: #dc2626;
            padding: 10px 14px;
            border-radius: 12px;
            margin-bottom: 16px;
            font-size: 0.82rem;
        }

        /* Field */
        .field {
            margin-bottom: 20px;
        }

        .field label {
            display: block;
            font-size: 0.82rem;
            font-weight: 700;
            color: #374151;
            margin-bottom: 8px;
        }

        .input-wrap {
            display: flex;
            align-items: center;
            border: 2px solid #e5e7eb;
            border-radius: 16px;
            padding: 11px 16px;
            background: #fff;
            transition: border-color 0.2s;
        }

        .input-wrap:focus-within {
            border-color: #6383FA;
        }

        .input-wrap svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
            margin-right: 12px;
            fill: #374151;
        }

        .input-wrap input {
            flex: 1;
            border: none;
            outline: none;
            font-size: 0.85rem;
            color: #374151;
            background: transparent;
        }

        .input-wrap input::placeholder {
            color: #9ca3af;
        }

        /* Button */
        .btn-login {
            width: 100%;
            background: #6383FA;
            color: #fff;
            border: none;
            border-radius: 16px;
            padding: 14px;
            font-size: 0.9rem;
            font-weight: 700;
            cursor: pointer;
            margin-top: 28px;
            transition: opacity 0.2s, transform 0.1s;
        }

        .btn-login:hover { opacity: 0.9; }
        .btn-login:active { transform: scale(0.98); }

        .register-link {
            text-align: center;
            margin-top: 20px;
            font-size: 0.83rem;
            color: #6b7280;
        }

        .register-link a {
            color: #6383FA;
            font-weight: 700;
            text-decoration: none;
        }

        @media (max-width: 768px) {
            .left-panel { display: none; }
            .right-panel { width: 100%; }
        }
    </style>
</head>
<body>

    {{-- LEFT PANEL --}}
    <div class="left-panel">

        <div class="circle-solid"></div>
        <div class="circle-ring-top"></div>

        {{-- Logo --}}
        <div class="logo-area">
            <img src="/logo1.png" alt="Mentora Logo">
            <span>mentora</span>
        </div>

        <h1 class="left-heading">Hai, Hallo!</h1>
        <p class="left-subtitle">
            Achieve Your Competition Goals<br>
            With Expert Mentors
        </p>

    </div>

    {{-- RIGHT PANEL --}}
    <div class="right-panel">

        {{-- Lingkaran bawah di dalam right-panel --}}
        <div class="circle-outline-bottom"></div>

        <div class="card">

            <h2>Welcome back</h2>

            @if(session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert-error">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="/login">
                @csrf

                {{-- Email --}}
                <div class="field">
                    <label>Email</label>
                    <div class="input-wrap">
                        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
                        </svg>
                        <input type="email" name="email" placeholder="Masukkan email mu" value="{{ old('email') }}">
                    </div>
                </div>

                {{-- Password --}}
                <div class="field">
                    <label>Password</label>
                    <div class="input-wrap">
                        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/>
                        </svg>
                        <input type="password" name="password" placeholder="Masukkan password">
                    </div>
                </div>

                <button type="submit" class="btn-login">Login</button>
            </form>

            <p class="register-link">
                Dont Have an account? <a href="/register">Create Account</a>
            </p>

        </div>
    </div>

</body>
</html>