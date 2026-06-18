<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - Mentora</title>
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
            <a href="/mentor/dashboard" class="flex items-center gap-3 text-white px-4 py-3 rounded-xl hover:bg-blue-500 text-sm">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M3 3h8v8H3zm0 10h8v8H3zm10-10h8v8h-8zm0 10h8v8h-8z"/></svg>
                Dashboard
            </a>
            <a href="/mentor/requests" class="flex items-center gap-3 text-white px-4 py-3 rounded-xl hover:bg-blue-500 text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                Request
            </a>
            <a href="/mentor/schedule" class="flex items-center gap-3 text-white px-4 py-3 rounded-xl hover:bg-blue-500 text-sm">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67V7z"/></svg>
                Schedule
            </a>
            <a href="/mentor/participants" class="flex items-center gap-3 text-white px-4 py-3 rounded-xl hover:bg-blue-500 text-sm">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/></svg>
                My Participants
            </a>
            <a href="/mentor/packages" class="flex items-center gap-3 text-white px-4 py-3 rounded-xl hover:bg-blue-500 text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                Packages
            </a>
            <a href="/mentor/reviews" class="flex items-center gap-3 text-white px-4 py-3 rounded-xl hover:bg-blue-500 text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                Review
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
            <a href="/mentor/dashboard"
                class="flex items-center gap-2 px-4 py-2 rounded-xl text-white text-sm font-semibold"
                style="background-color:#6383FA;">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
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

            {{-- KIRI: Profile card + Form --}}
            <div class="flex-1">

                {{-- Profile Card --}}
                <div class="bg-white rounded-2xl p-6 shadow-sm mb-5">
                    <div class="flex gap-5 items-start">
                        @if($mentor && $mentor->photo)
                            <img src="{{ asset('storage/'.$mentor->photo) }}" class="w-20 h-20 rounded-full object-cover flex-shrink-0">
                        @else
                            <div class="w-20 h-20 rounded-full flex items-center justify-center text-white text-2xl font-bold flex-shrink-0" style="background:#6383FA;">
                                {{ strtoupper(substr($user->username, 0, 1)) }}
                            </div>
                        @endif
                        <div class="flex-1">
                            <h2 class="text-lg font-bold text-gray-800 mb-0.5">{{ $mentor->name ?? $user->username }}</h2>
                            <p class="text-gray-500 text-sm mb-3">{{ $mentor->bio ?? 'Belum ada bio.' }}</p>
                            <div class="grid grid-cols-2 gap-x-8 gap-y-2">
                                <div class="flex items-center gap-2 text-gray-500 text-sm">
                                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    {{ $user->email }}
                                </div>
                                <div class="flex items-center gap-2 text-gray-500 text-sm">
                                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    Daftar pada {{ $user->created_at->format('d M Y') }}
                                </div>
                                <div class="flex items-center gap-2 text-gray-500 text-sm">
                                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                    {{ $user->phone ?? '-' }}
                                </div>
                                <div class="flex items-center gap-2 text-gray-500 text-sm">
                                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    {{ $mentor->skill ?? '-' }}
                                </div>
                                @if($mentor && $mentor->linkedin)
                                <div class="flex items-center gap-2 text-gray-500 text-sm">
                                    <span class="text-blue-600 font-bold text-xs flex-shrink-0">in</span>
                                    {{ $mentor->linkedin }}
                                </div>
                                @endif
                                @if($mentor && $mentor->portfolio)
                                <div class="flex items-center gap-2 text-gray-500 text-sm">
                                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3"/></svg>
                                    {{ $mentor->portfolio }}
                                </div>
                                @endif
                                @if($mentor && $mentor->experience)
                                <div class="flex items-center gap-2 text-gray-500 text-sm">
                                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    {{ $mentor->experience }} Tahun
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Form --}}
                <div class="bg-white rounded-2xl p-6 shadow-sm">
                    <form method="POST" action="/mentor/edit-profile" enctype="multipart/form-data" id="mentor-form">
                        @csrf

                        <div class="mb-5">
                            <label class="block text-gray-700 text-sm font-semibold mb-1.5">Foto Profil</label>
                            <input type="file" name="photo" accept="image/*"
                                class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:text-white file:cursor-pointer file:bg-blue-500">
                        </div>

                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-gray-700 text-sm font-semibold mb-1.5">Username</label>
                                <div class="flex items-center border border-gray-200 rounded-xl px-4 py-2.5 gap-3">
                                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/></svg>
                                    <input type="text" name="name" value="{{ $mentor->name ?? $user->username }}" class="flex-1 text-sm focus:outline-none text-gray-700">
                                </div>
                            </div>
                            <div>
                                <label class="block text-gray-700 text-sm font-semibold mb-1.5">Email</label>
                                <div class="flex items-center border border-gray-200 rounded-xl px-4 py-2.5 gap-3">
                                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
                                    <input type="email" name="email" value="{{ $user->email }}" class="flex-1 text-sm focus:outline-none text-gray-700">
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-gray-700 text-sm font-semibold mb-1.5">No. Telepon</label>
                                <div class="flex items-center border border-gray-200 rounded-xl px-4 py-2.5 gap-3">
                                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M6.62 10.79a15.05 15.05 0 006.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg>
                                    <input type="text" name="phone" value="{{ $user->phone }}" class="flex-1 text-sm focus:outline-none text-gray-700">
                                </div>
                            </div>
                            <div>
                                <label class="block text-gray-700 text-sm font-semibold mb-1.5">Bidang Keahlian</label>
                                <div class="flex items-center border border-gray-200 rounded-xl px-4 py-2.5 gap-3">
                                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    <select name="skill" class="flex-1 text-sm focus:outline-none text-gray-700 bg-transparent">
                                        @foreach(['Business & Innovation','UI/UX Design','Data & AI','Web Development','Security & Network'] as $cat)
                                            <option value="{{ $cat }}" {{ ($mentor->skill ?? '') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-semibold mb-1.5">Bio</label>
                            <textarea name="bio" rows="3" placeholder="Ceritakan tentang dirimu..."
                                class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-blue-400 resize-none">{{ $mentor->bio ?? '' }}</textarea>
                        </div>

                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-gray-700 text-sm font-semibold mb-1.5">Ubah Password</label>
                                <div class="flex items-center border border-gray-200 rounded-xl px-4 py-2.5 gap-3">
                                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/></svg>
                                    <input type="password" name="password" placeholder="Kosongkan jika tidak diubah" class="flex-1 text-sm focus:outline-none text-gray-700">
                                </div>
                            </div>
                            <div>
                                <label class="block text-gray-700 text-sm font-semibold mb-1.5">Pengalaman Kerja (Tahun)</label>
                                <div class="flex items-center border border-gray-200 rounded-xl px-4 py-2.5 gap-3">
                                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <input type="number" name="experience" value="{{ $mentor->experience ?? 0 }}" min="0" class="flex-1 text-sm focus:outline-none text-gray-700">
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-gray-700 text-sm font-semibold mb-1.5">LinkedIn</label>
                                <div class="flex items-center border border-gray-200 rounded-xl px-4 py-2.5 gap-3">
                                    <span class="text-blue-600 font-bold text-xs flex-shrink-0">in</span>
                                    <input type="url" name="linkedin" value="{{ $mentor->linkedin ?? '' }}" placeholder="https://linkedin.com/in/username" class="flex-1 text-sm focus:outline-none text-gray-700">
                                </div>
                            </div>
                            <div>
                                <label class="block text-gray-700 text-sm font-semibold mb-1.5">Portofolio Pribadi (Opsional)</label>
                                <div class="flex items-center border border-gray-200 rounded-xl px-4 py-2.5 gap-3">
                                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                                    <input type="url" name="portfolio" value="{{ $mentor->portfolio ?? '' }}" placeholder="https://portofolio.com" class="flex-1 text-sm focus:outline-none text-gray-700">
                                </div>
                            </div>
                        </div>

                    </form>
                </div>
            </div>

            {{-- KANAN: Stats + Tombol --}}
            <div class="w-48 flex-shrink-0 flex flex-col gap-4">

                <div class="bg-white rounded-2xl p-5 shadow-sm">
                    <div class="flex justify-between items-start mb-2">
                        <p class="text-gray-500 text-xs font-medium">Active Participant</p>
                        <svg class="w-5 h-5" style="color:#6383FA" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <p class="text-3xl font-bold text-gray-800">{{ $activeParticipants ?? 0 }}</p>
                </div>

                <div class="bg-white rounded-2xl p-5 shadow-sm">
                    <div class="flex justify-between items-start mb-2">
                        <p class="text-gray-500 text-xs font-medium">Upcoming Sessions</p>
                        <svg class="w-5 h-5" style="color:#6383FA" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                        </svg>
                    </div>
                    <p class="text-3xl font-bold text-gray-800">{{ $upcomingSessions ?? 0 }}</p>
                </div>

                <div class="bg-white rounded-2xl p-5 shadow-sm">
                    <div class="flex justify-between items-start mb-2">
                        <p class="text-gray-500 text-xs font-medium">Average Rating</p>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.957a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.37 2.448a1 1 0 00-.364 1.118l1.287 3.957c.3.921-.755 1.688-1.54 1.118l-3.37-2.448a1 1 0 00-1.175 0l-3.37 2.448c-.784.57-1.838-.197-1.54-1.118l1.287-3.957a1 1 0 00-.364-1.118L2.063 9.384c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.95-.69l1.286-3.957z"/>
                        </svg>
                    </div>
                    <p class="text-3xl font-bold text-gray-800">{{ $mentor ? number_format(\App\Models\Review::where('mentor_id', $mentor->id)->avg('rating') ?? 0, 1) : '0.0' }}</p>
                </div>

                <button type="submit" form="mentor-form"
                    class="w-full text-white py-3 rounded-xl font-bold text-sm hover:opacity-90 transition"
                    style="background:#6383FA;">
                    Simpan<br>Perubahan
                </button>

                <form method="POST" action="/mentor/delete-account"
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