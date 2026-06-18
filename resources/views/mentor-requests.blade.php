<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Incoming Requests - Mentora</title>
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
            <a href="/mentor/dashboard"
               class="flex items-center gap-3 text-white px-4 py-3 rounded-xl hover:bg-blue-500 text-sm">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M3 3h8v8H3zm0 10h8v8H3zm10-10h8v8h-8zm0 10h8v8h-8z"/></svg>
                Dashboard
            </a>

            {{-- ACTIVE --}}
            <a href="/mentor/requests"
               class="flex items-center gap-3 bg-white text-blue-600 px-4 py-3 rounded-xl font-semibold text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                Request
                @if($requests->count() > 0)
                    <span class="ml-auto w-5 h-5 rounded-full bg-red-500 text-white text-xs flex items-center justify-center font-bold">
                        {{ $requests->count() }}
                    </span>
                @endif
            </a>

            <a href="/mentor/schedule"
               class="flex items-center gap-3 text-white px-4 py-3 rounded-xl hover:bg-blue-500 text-sm">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67V7z"/></svg>
                Schedule
            </a>

            <a href="/mentor/participants"
               class="flex items-center gap-3 text-white px-4 py-3 rounded-xl hover:bg-blue-500 text-sm">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/></svg>
                My Participants
            </a>

            <a href="/mentor/packages"
               class="flex items-center gap-3 text-white px-4 py-3 rounded-xl hover:bg-blue-500 text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
                Packages
            </a>

            <a href="/mentor/reviews"
               class="flex items-center gap-3 text-white px-4 py-3 rounded-xl hover:bg-blue-500 text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                </svg>
                Review
            </a>
        </nav>

        <form method="POST" action="/logout" class="mt-auto">
            @csrf
            <button type="submit"
                class="w-full bg-red-500 text-white py-3 rounded-xl hover:bg-red-600 font-semibold text-sm">
                Log out
            </button>
        </form>
    </div>

    {{-- Main Content --}}
    <div class="ml-56 flex-1 p-8">

        {{-- Header --}}
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-800">Incoming Requests</h1>
            <p class="text-gray-400 text-sm mt-1">
                You have {{ $requests->count() }} pending request{{ $requests->count() != 1 ? 's' : '' }}
            </p>
        </div>

        {{-- Success/Error message --}}
        @if(session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-3 rounded-xl mb-6 text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        {{-- Request Cards --}}
        @if($requests->isEmpty())
            <div class="bg-white rounded-2xl p-16 text-center shadow-sm">
                <svg class="w-14 h-14 mx-auto mb-4 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                <p class="text-gray-400 font-medium">Belum ada permintaan masuk</p>
                <p class="text-gray-300 text-sm mt-1">Permintaan dari peserta akan muncul di sini</p>
            </div>
        @else
            <div class="flex flex-col gap-4 max-w-3xl">
                @foreach($requests as $req)
                <div class="bg-white rounded-2xl p-6 shadow-sm">

                    {{-- User Info --}}
                    <div class="flex items-center gap-4 mb-5">
                        {{-- Foto user --}}
                        @if($req->user && $req->user->photo ?? null)
                            <img src="{{ asset('storage/' . $req->user->photo) }}"
                                 class="w-14 h-14 rounded-full object-cover flex-shrink-0">
                        @else
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($req->user->username ?? 'U') }}&background=6383FA&color=fff&size=56"
                                 class="w-14 h-14 rounded-full flex-shrink-0">
                        @endif

                        {{-- Nama & deskripsi --}}
                        <div>
                            <h3 class="font-bold text-gray-800 text-base">
                                {{ $req->user->username ?? 'Pengguna' }}
                            </h3>
                            <p class="text-gray-400 text-sm mt-0.5">{{ $req->title }}</p>
                            @if($req->message ?? null)
                                <p class="text-gray-400 text-xs mt-1 italic">"{{ $req->message }}"</p>
                            @endif
                        </div>

                        {{-- Tanggal request --}}
                        <div class="ml-auto text-right">
                            <p class="text-gray-300 text-xs">
                                {{ \Carbon\Carbon::parse($req->created_at)->format('d M Y') }}
                            </p>
                            <p class="text-gray-300 text-xs mt-0.5">
                                {{ \Carbon\Carbon::parse($req->created_at)->format('H:i') }}
                            </p>
                        </div>
                    </div>

                    {{-- Info sesi --}}
                    <div class="flex gap-4 mb-5 px-1">
                        <div class="flex items-center gap-1.5 text-gray-400 text-xs">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            {{ $req->scheduled_at ? \Carbon\Carbon::parse($req->scheduled_at)->format('d M Y, H:i') : 'Jadwal belum ditentukan' }}
                        </div>
                        <div class="flex items-center gap-1.5 text-gray-400 text-xs">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ $req->duration ?? 1 }} hour{{ ($req->duration ?? 1) > 1 ? 's' : '' }}
                        </div>
                    </div>

                    {{-- Tombol Accept & Decline --}}
                    <div class="flex gap-3">
                        <form method="POST" action="/booking/{{ $req->id }}/accept" class="flex-1">
                            @csrf
                            <button type="submit"
                                class="w-full flex items-center justify-center gap-2 py-3 rounded-2xl text-white text-sm font-bold hover:opacity-90 transition"
                                style="background-color:#6383FA;">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                </svg>
                                Accept
                            </button>
                        </form>
                        <form method="POST" action="/booking/{{ $req->id }}/decline" class="flex-1">
                            @csrf
                            <button type="submit"
                                class="w-full flex items-center justify-center gap-2 py-3 rounded-2xl text-sm font-bold border-2 transition hover:bg-gray-50"
                                style="border-color:#EEF2FF; color:#6383FA; background:#EEF2FF;">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                                Decline
                            </button>
                        </form>
                    </div>

                </div>
                @endforeach
            </div>
        @endif

    </div>
</body>
</html>