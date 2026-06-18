<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Mentora</title>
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

        /* ---- Left Panel (Brand) ---- */
        .left-panel {
            width: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            background-color: #6383FA;
        }

        /* ---- Right Panel (Form) ---- */
        .right-panel {
            width: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-y: auto;
            padding: 24px 32px;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        .right-panel::-webkit-scrollbar {
        display: none; /* Chrome, Safari */
        }

        .card {
            background: #ffffff;
            border-radius: 24px;
            padding: 40px 44px;
            width: 100%;
            max-width: 480px;
            position: relative;
            z-index: 1;
        }

        .card h2 {
            font-size: 1.6rem;
            font-weight: 800;
            color: #1a1a2e;
            text-align: center;
            margin-bottom: 24px;
            letter-spacing: -0.3px;
        }

        /* Error box */
        .error-box {
            background: #fee2e2;
            color: #dc2626;
            padding: 10px 14px;
            border-radius: 12px;
            margin-bottom: 16px;
            font-size: 0.82rem;
        }

        /* Field group */
        .field {
            margin-bottom: 14px;
        }

        .field label {
            display: block;
            font-size: 0.82rem;
            font-weight: 700;
            color: #374151;
            margin-bottom: 6px;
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
            color: #374151;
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

        /* Submit button */
        .btn-submit {
            width: 100%;
            background: #6383FA;
            color: #fff;
            border: none;
            border-radius: 16px;
            padding: 14px;
            font-size: 0.9rem;
            font-weight: 700;
            cursor: pointer;
            margin-top: 8px;
            letter-spacing: 0.2px;
            transition: opacity 0.2s, transform 0.1s;
        }

        .btn-submit:hover { opacity: 0.9; }
        .btn-submit:active { transform: scale(0.98); }

        .login-link {
            text-align: center;
            margin-top: 16px;
            font-size: 0.83rem;
            color: #6b7280;
        }

        .login-link a {
            color: #6383FA;
            font-weight: 700;
            text-decoration: none;
        }

        /* Lingkaran kiri atas — tetap di dalam left-panel */
        .circle-top-left {
            position: absolute;
            width: 380px;
            height: 380px;
            border-radius: 50%;
            border: 30px solid rgba(255,255,255,0.60);
            top: -130px;
            left: -80px;
            pointer-events: none;
        }

        /* Lingkaran bawah — fixed agar bisa melewati batas panel (sisi kanan) */
        .circle-bottom-right {
            position: fixed;
            width: 420px;
            height: 420px;
            border-radius: 50%;
            border: 30px solid rgba(255,255,255,0.55);
            bottom: -120px;
            right: 540px;
            pointer-events: none;
            z-index: 0;
        }

        .logo-center {
            position: relative;
            z-index: 10;
        }

        .logo-center img {
            width: clamp(140px, 12vw, 200px);
            filter: brightness(0) invert(1);
            object-fit: contain;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .left-panel { display: none; }
            .right-panel { width: 100%; }
            .circle-bottom-right { display: none; }
        }
    </style>
</head>
<body>

    {{-- LEFT: Brand panel dengan lingkaran atas + logo --}}
    <div class="left-panel">
        <div class="circle-top-left"></div>

        {{-- Logo only (white) --}}
        <div class="logo-center">
            <img src="/logo1.png" alt="Mentora Logo">
        </div>
    </div>

    {{-- RIGHT: Form Card --}}
    <div class="right-panel">
        <div class="card">
            <h2>Welcome to Mentora</h2>

            @if($errors->any())
                <div class="error-box">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="/register">
                @csrf

                {{-- Username --}}
                <div class="field">
                    <label>Username</label>
                    <div class="input-wrap">
                        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/>
                        </svg>
                        <input type="text" name="username" placeholder="Masukkan nama mu" value="{{ old('username') }}">
                    </div>
                </div>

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

                {{-- No. Telepon --}}
                <div class="field">
                    <label>No. Telepon</label>
                    <div class="input-wrap">
                        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M6.62 10.79a15.05 15.05 0 006.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
                        </svg>
                        <input type="text" name="phone" placeholder="Masukkan no. telepon" value="{{ old('phone') }}">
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

                {{-- Konfirmasi Password --}}
                <div class="field" style="margin-bottom: 20px;">
                    <label>Konfirmasi Password</label>
                    <div class="input-wrap">
                        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/>
                        </svg>
                        <input type="password" name="password_confirmation" placeholder="Konfirmasi password">
                    </div>
                </div>

                <button type="submit" class="btn-submit">Daftar</button>
            </form>

            <p class="login-link">
                Already account? <a href="/login">Login</a>
            </p>
        </div>
    </div>

    {{-- Lingkaran bawah di luar panel agar bisa melewati batas --}}
    <div class="circle-bottom-right"></div>

</body>
</html>