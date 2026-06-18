<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mentor - Mentora</title>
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

        /* ---- Left Panel ---- */
        .left-panel {
            width: 50%;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 0 60px;
        }
        .circle-solid {
            position: absolute;
            width: 280px; height: 280px;
            border-radius: 50%;
            background-color: rgba(140,163,255,0.75);
            top: -80px; left: -60px;
            pointer-events: none;
        }
        .circle-ring-top {
            position: absolute;
            width: 360px; height: 360px;
            border-radius: 50%;
            border: 25px solid rgba(255,255,255,0.85);
            top: -115px; left: -95px;
            pointer-events: none;
        }
        .logo-area {
            position: relative; z-index: 10;
            display: flex; align-items: center; gap: 12px;
            margin-bottom: 40px; margin-top: 90px;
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
            position: relative; z-index: 10;
            font-size: 4rem;
            font-weight: 800; color: #fff;
            line-height: 1.1; margin-bottom: 16px;
        }
        .left-subtitle {
            position: relative; z-index: 10;
            font-size: 1.05rem;
            color: rgba(255,255,255,0.85);
            line-height: 1.6;
        }

        /* ---- Right Panel ---- */
        .right-panel {
            width: 50%;
            display: flex; align-items: center; justify-content: center;
            padding: 24px 32px;
            position: relative; z-index: 1;
            background-color: #6383FA;
            overflow: visible;
        }
        .circle-outline-bottom {
            position: absolute;
            width: 420px; height: 420px;
            border-radius: 50%;
            border: 50px solid rgba(255,255,255,0.45);
            bottom: -150px; left: -100px;
            pointer-events: none;
            z-index: 0;
        }
        .card {
            background: #fff; border-radius: 24px;
            padding: 36px 40px; width: 100%; max-width: 580px;
            position: relative; z-index: 2;
        }
        .card h2 { font-size: 1.5rem; font-weight: 800; color: #1a1a2e; margin-bottom: 4px; }
        .card .subtitle { font-size: 0.82rem; color: #9ca3af; margin-bottom: 24px; }
        .section-label {
            font-size: 0.7rem; font-weight: 700; color: #9ca3af;
            letter-spacing: 1.5px; text-transform: uppercase;
            margin-bottom: 14px; margin-top: 20px;
        }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px; }
        .field label { display: block; font-size: 0.8rem; font-weight: 700; color: #374151; margin-bottom: 6px; }
        .input-wrap {
            display: flex; align-items: center;
            border: 2px solid #e5e7eb; border-radius: 16px;
            padding: 10px 14px; background: #fff;
            transition: border-color 0.2s;
        }
        .input-wrap:focus-within { border-color: #6383FA; }
        .input-wrap svg { width: 17px; height: 17px; flex-shrink: 0; margin-right: 10px; fill: #374151; }
        .input-wrap input, .input-wrap select {
            flex: 1; border: none; outline: none;
            font-size: 0.83rem; color: #374151; background: transparent;
        }
        .input-wrap select { cursor: pointer; }
        .alert-error {
            background: #fee2e2; color: #dc2626;
            padding: 10px 14px; border-radius: 12px;
            margin-bottom: 16px; font-size: 0.82rem;
        }
        .btn-submit {
            width: 100%; background: #6383FA; color: #fff;
            border: none; border-radius: 16px; padding: 14px;
            font-size: 0.9rem; font-weight: 700; cursor: pointer;
            margin-top: 20px; transition: opacity 0.2s;
        }
        .btn-submit:hover { opacity: 0.9; }
        .login-link { text-align: center; margin-top: 14px; font-size: 0.83rem; color: #6b7280; }
        .login-link a { color: #6383FA; font-weight: 700; text-decoration: none; }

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

        <div class="logo-area">
            <img src="{{ asset('logo1.png') }}" alt="Mentora Logo">
            <span>mentora</span>
        </div>
        <h1 class="left-heading">Join as a Mentor</h1>
        <p class="left-subtitle">
           Share your experiences, help participants achieve success<br>
        and build your professional reputation with Mentora.
        </p>
    </div>

    {{-- RIGHT PANEL --}}
    <div class="right-panel">

        {{-- Lingkaran bawah di dalam right-panel --}}
        <div class="circle-outline-bottom"></div>

        <div class="card">
            <h2>Hello! Mentor Account Registration</h2>
            <p class="subtitle">Lengkapi informasi keahlian & karir profesional Anda.</p>

            @if($errors->any())
                <div class="alert-error">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="/register-mentor">
                @csrf

                {{-- Nama & Email --}}
                <div class="grid-2">
                    <div class="field">
                        <label>Nama Lengkap</label>
                        <div class="input-wrap">
                            <svg viewBox="0 0 24 24"><path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/></svg>
                            <input type="text" name="name" placeholder="Masukkan nama lengkap" value="{{ old('name') }}">
                        </div>
                    </div>
                    <div class="field">
                        <label>Email</label>
                        <div class="input-wrap">
                            <svg viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
                            <input type="email" name="email" placeholder="Masukkan email" value="{{ old('email') }}">
                        </div>
                    </div>
                </div>

                {{-- Password & No. Telepon --}}
                <div class="grid-2">
                    <div class="field">
                        <label>Kata Sandi</label>
                        <div class="input-wrap">
                            <svg viewBox="0 0 24 24"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/></svg>
                            <input type="password" name="password" placeholder="Masukkan kata sandi">
                        </div>
                    </div>
                    <div class="field">
                        <label>No. Telepon</label>
                        <div class="input-wrap">
                            <svg viewBox="0 0 24 24"><path d="M6.62 10.79a15.05 15.05 0 006.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg>
                            <input type="text" name="phone" placeholder="Masukkan no. telepon" value="{{ old('phone') }}">
                        </div>
                    </div>
                </div>

                {{-- Section label --}}
                <p class="section-label">Informasi Karir & Portofolio</p>

                {{-- Bidang Keahlian & Pengalaman --}}
                <div class="grid-2">
                    <div class="field">
                        <label>Bidang Keahlian Utama</label>
                        <div class="input-wrap">
                            <svg viewBox="0 0 24 24"><path d="M20 6h-4V4c0-1.1-.9-2-2-2h-4c-1.1 0-2 .9-2 2v2H4c-1.1 0-2 .9-2 2v11c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2zm-8 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm2-9h-4V4h4v2z"/></svg>
                            <select name="skill">
                                <option value="">Pilih bidang...</option>
                                <option value="UI/UX Design"           {{ old('skill')=='UI/UX Design'?'selected':'' }}>UI/UX Design</option>
                                <option value="Web Development"        {{ old('skill')=='Web Development'?'selected':'' }}>Web Development</option>
                                <option value="Data & AI"              {{ old('skill')=='Data & AI'?'selected':'' }}>Data & AI</option>
                                <option value="Business & Innovation"  {{ old('skill')=='Business & Innovation'?'selected':'' }}>Business & Innovation</option>
                                <option value="Digital Marketing"      {{ old('skill')=='Digital Marketing'?'selected':'' }}>Digital Marketing</option>
                                <option value="Security & Network"     {{ old('skill')=='Security & Network'?'selected':'' }}>Security & Network</option>
                            </select>
                        </div>
                    </div>
                    <div class="field">
                        <label>Pengalaman Kerja (Tahun)</label>
                        <div class="input-wrap">
                            <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>
                            <input type="number" name="experience" min="0" max="50" placeholder="Contoh: 3" value="{{ old('experience', 0) }}">
                        </div>
                    </div>
                </div>

                {{-- LinkedIn & Portofolio --}}
                <div class="grid-2">
                    <div class="field">
                        <label>Tautan LinkedIn</label>
                        <div class="input-wrap">
                            <svg viewBox="0 0 24 24" style="fill:#0077B5;"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                            <input type="url" name="linkedin" placeholder="https://linkedin.com/in/username" value="{{ old('linkedin') }}">
                        </div>
                    </div>
                    <div class="field">
                        <label>Portofolio Pribadi (Opsional)</label>
                        <div class="input-wrap">
                            <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/></svg>
                            <input type="url" name="portfolio" placeholder="https://portofolio.com" value="{{ old('portfolio') }}">
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-submit">Daftar Sekarang</button>
            </form>

            <p class="login-link">
                Already have an account? <a href="/login">Login</a>
            </p>
        </div>
    </div>

</body>
</html>