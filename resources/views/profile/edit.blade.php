<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Mentora</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>* { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-gray-100 min-h-screen flex">

    {{-- Sidebar --}}
    <div class="w-56 min-h-screen flex flex-col p-6 fixed" style="background-color:#6383FA;">
        <div class="flex justify-center mb-10">
            <img src="{{ asset('logo.png') }}" class="w-36 object-contain" style="filter:brightness(10);">
        </div>
        <nav class="flex flex-col gap-1 flex-1">
            <a href="/dashboard" class="flex items-center gap-3 text-white px-4 py-3 rounded-xl hover:bg-blue-500 text-sm">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M3 3h8v8H3zm0 10h8v8H3zm10-10h8v8h-8zm0 10h8v8h-8z"/></svg>
                Dashboard
            </a>
            <a href="/find-mentor" class="flex items-center gap-3 text-white px-4 py-3 rounded-xl hover:bg-blue-500 text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
                Find Mentor
            </a>
            <a href="/my-mentor" class="flex items-center gap-3 text-white px-4 py-3 rounded-xl hover:bg-blue-500 text-sm">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/></svg>
                My Mentor
            </a>
            <a href="/schedule" class="flex items-center gap-3 text-white px-4 py-3 rounded-xl hover:bg-blue-500 text-sm">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67V7z"/></svg>
                Schedule
            </a>
            <a href="/history" class="flex items-center gap-3 text-white px-4 py-3 rounded-xl hover:bg-blue-500 text-sm">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M13 3a9 9 0 0 0-9 9H1l3.89 3.89.07.14L9 12H6c0-3.87 3.13-7 7-7s7 3.13 7 7-3.13 7-7 7c-1.93 0-3.68-.79-4.94-2.06l-1.42 1.42A8.954 8.954 0 0 0 13 21a9 9 0 0 0 0-18zm-1 5v5l4.28 2.54.72-1.21-3.5-2.08V8H12z"/></svg>
                History
            </a>
        </nav>
        <form method="POST" action="/logout" class="mt-auto">
            @csrf
            <button type="submit" class="w-full bg-red-500 text-white py-3 rounded-xl hover:bg-red-600 font-semibold text-sm">Log out</button>
        </form>
    </div>

    {{-- Main --}}
    <div class="ml-56 flex-1 p-8">

        {{-- Header --}}
        <div class="flex justify-between items-start mb-6">
            <a href="/dashboard" class="flex items-center gap-2 px-4 py-2 rounded-xl text-white text-sm font-semibold" style="background-color:#6383FA;">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Kembali
            </a>
            <div class="text-right">
                <h1 class="text-xl font-bold text-gray-800">My Profile</h1>
                <p class="text-gray-500 text-sm">Kelola profil dan referensi mentoring Anda</p>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-3 rounded-xl mb-4 text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 text-red-600 px-4 py-3 rounded-xl mb-4 text-sm">
                @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
            </div>
        @endif

        <div class="flex gap-6">

            {{-- Kiri --}}
            <div class="flex-1">

                {{-- Profile Card --}}
                <div class="bg-white rounded-2xl p-6 shadow-sm mb-5">
                    <div class="flex gap-5 items-start">
                        @if(Auth::user()->photo ?? null)
                            <img src="{{ asset('storage/'.Auth::user()->photo) }}" class="w-20 h-20 rounded-full object-cover flex-shrink-0">
                        @else
                            <div class="w-20 h-20 rounded-full flex-shrink-0 flex items-center justify-center text-white text-2xl font-bold" style="background:#6383FA;">
                                {{ strtoupper(substr(Auth::user()->username, 0, 1)) }}
                            </div>
                        @endif
                        <div class="flex-1">
                            <h2 class="text-lg font-bold text-gray-800 mb-0.5">{{ Auth::user()->username }}</h2>
                            <p class="text-gray-500 text-sm mb-3">{{ Auth::user()->bio ?? 'Belum ada bio.' }}</p>
                            <div class="grid grid-cols-2 gap-x-8 gap-y-2">
                                <div class="flex items-center gap-2 text-gray-500 text-sm">
                                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    {{ Auth::user()->email }}
                                </div>
                                <div class="flex items-center gap-2 text-gray-500 text-sm">
                                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    Daftar pada {{ Auth::user()->created_at->format('d M Y') }}
                                </div>
                                <div class="flex items-center gap-2 text-gray-500 text-sm">
                                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                    {{ Auth::user()->phone ?? '-' }}
                                </div>
                                <div class="flex items-center gap-2 text-gray-500 text-sm">
                                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                                    {{ Auth::user()->instansi ?? '-' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Form --}}
                <div class="bg-white rounded-2xl p-6 shadow-sm">
                    <form id="profile-form" method="POST" action="/profile/update" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-semibold mb-1.5">Foto Profil</label>
                            <input type="file" name="photo" accept="image/*"
                                class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:text-white file:cursor-pointer file:bg-blue-500">
                        </div>

                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-gray-700 text-sm font-semibold mb-1.5">Username</label>
                                <div class="flex items-center border border-gray-200 rounded-xl px-4 py-2.5 gap-3">
                                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/></svg>
                                    <input type="text" name="username" value="{{ old('username', Auth::user()->username) }}"
                                        class="flex-1 text-sm focus:outline-none text-gray-700">
                                </div>
                            </div>
                            <div>
                                <label class="block text-gray-700 text-sm font-semibold mb-1.5">Email</label>
                                <div class="flex items-center border border-gray-200 rounded-xl px-4 py-2.5 gap-3">
                                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
                                    <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}"
                                        class="flex-1 text-sm focus:outline-none text-gray-700">
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-gray-700 text-sm font-semibold mb-1.5">No. Telepon</label>
                                <div class="flex items-center border border-gray-200 rounded-xl px-4 py-2.5 gap-3">
                                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M6.62 10.79a15.05 15.05 0 006.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg>
                                    <input type="text" name="phone" value="{{ old('phone', Auth::user()->phone) }}"
                                        class="flex-1 text-sm focus:outline-none text-gray-700">
                                </div>
                            </div>
                            <div>
                                <label class="block text-gray-700 text-sm font-semibold mb-1.5">Instansi/Universitas</label>
                                <div class="flex items-center border border-gray-200 rounded-xl px-4 py-2.5 gap-3">
                                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                                    <input type="text" name="instansi" value="{{ old('instansi', Auth::user()->instansi) }}"
                                        class="flex-1 text-sm focus:outline-none text-gray-700">
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-semibold mb-1.5">Bio</label>
                            <textarea name="bio" rows="3" placeholder="Ceritakan tentang dirimu..."
                                class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-blue-400 resize-none">{{ old('bio', Auth::user()->bio) }}</textarea>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-gray-700 text-sm font-semibold mb-1.5">Password Baru</label>
                                <div class="flex items-center border border-gray-200 rounded-xl px-4 py-2.5 gap-3">
                                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/></svg>
                                    <input type="password" name="password" placeholder="Kosongkan jika tidak diubah"
                                        class="flex-1 text-sm focus:outline-none text-gray-700">
                                </div>
                            </div>
                            <div>
                                <label class="block text-gray-700 text-sm font-semibold mb-1.5">Konfirmasi Password</label>
                                <div class="flex items-center border border-gray-200 rounded-xl px-4 py-2.5 gap-3">
                                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/></svg>
                                    <input type="password" name="password_confirmation" placeholder="Ulangi password baru"
                                        class="flex-1 text-sm focus:outline-none text-gray-700">
                                </div>
                            </div>
                        </div>

                    </form>
                </div>
            </div>

            {{-- Kanan: Stats + Tombol --}}
            <div class="w-48 flex-shrink-0 flex flex-col gap-4">

                <div class="bg-white rounded-2xl p-5 shadow-sm">
                    <div class="flex justify-between items-start mb-2">
                        <p class="text-gray-500 text-xs font-medium">Active Sessions</p>
                        <svg class="w-5 h-5" style="color:#6383FA" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                        </svg>
                    </div>
                    <p class="text-3xl font-bold text-gray-800">
                        {{ \App\Models\Session::where('user_id', Auth::id())->where('status', 'upcoming')->count() }}
                    </p>
                </div>

                <div class="bg-white rounded-2xl p-5 shadow-sm">
                    <div class="flex justify-between items-start mb-2">
                        <p class="text-gray-500 text-xs font-medium">Hours Learned</p>
                        <svg class="w-5 h-5" style="color:#9B59B6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                        </svg>
                    </div>
                    <p class="text-3xl font-bold text-gray-800">{{ Auth::user()->hours_learned ?? 0 }}j</p>
                </div>

                <div class="bg-white rounded-2xl p-5 shadow-sm">
                    <div class="flex justify-between items-start mb-2">
                        <p class="text-gray-500 text-xs font-medium">Progress</p>
                        <svg class="w-5 h-5" style="color:#27AE60" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/>
                        </svg>
                    </div>
                    <p class="text-3xl font-bold text-gray-800">{{ Auth::user()->progress ?? 0 }}%</p>
                </div>

                <button type="submit" form="profile-form"
                    class="w-full text-white py-3 rounded-xl font-bold text-sm hover:opacity-90 transition"
                    style="background:#6383FA;">
                    Simpan<br>Perubahan
                </button>

                <form method="POST" action="/profile/delete"
                    onsubmit="return confirm('Yakin ingin menghapus akun?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="w-full py-3 rounded-xl font-bold text-sm border-2 text-red-500 hover:bg-red-50 transition"
                        style="border-color:#fca5a5;">
                        Hapus Akun
                    </button>
                </form>

            </div>
        </div>
    </div>
</body>
</html>