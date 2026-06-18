<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Mentor - Mentora</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex">

    {{-- Sidebar --}}
    <div class="w-56 min-h-screen flex flex-col p-6 fixed" style="background-color: #6383FA;">

        {{-- Logo --}}
        <div class="flex justify-center mb-10">
            <img src="{{ asset('logo.png') }}" class="w-36 object-contain" style="filter: brightness(10);">
        </div>

        {{-- Nav Links --}}
        <nav class="flex flex-col gap-1 flex-1">

            {{-- Dashboard --}}
            <a href="/dashboard" class="flex items-center gap-3 text-white px-4 py-3 rounded-xl hover:bg-blue-500">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M3 3h8v8H3zm0 10h8v8H3zm10-10h8v8h-8zm0 10h8v8h-8z"/>
                </svg>
                Dashboard
            </a>

            {{-- Find Mentor --}}
            <a href="/find-mentor" class="flex items-center gap-3 text-white px-4 py-3 rounded-xl hover:bg-blue-500">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="M21 21l-4.35-4.35"/>
                </svg>
                Find Mentor
            </a>

            {{-- My Mentor - ACTIVE --}}
            <a href="/my-mentor" class="flex items-center gap-3 bg-white text-blue-600 px-4 py-3 rounded-xl font-semibold">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/>
                </svg>
                My Mentor
            </a>

            {{-- Schedule --}}
            <a href="/schedule" class="flex items-center gap-3 text-white px-4 py-3 rounded-xl hover:bg-blue-500">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67V7z"/>
                </svg>
                Schedule
            </a>

            {{-- History --}}
            <a href="/history" class="flex items-center gap-3 text-white px-4 py-3 rounded-xl hover:bg-blue-500">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M13 3a9 9 0 0 0-9 9H1l3.89 3.89.07.14L9 12H6c0-3.87 3.13-7 7-7s7 3.13 7 7-3.13 7-7 7c-1.93 0-3.68-.79-4.94-2.06l-1.42 1.42A8.954 8.954 0 0 0 13 21a9 9 0 0 0 0-18zm-1 5v5l4.28 2.54.72-1.21-3.5-2.08V8H12z"/>
                </svg>
                History
            </a>

        </nav>

        {{-- Logout --}}
        <form method="POST" action="/logout" class="mt-auto">
            @csrf
            <button type="submit" class="w-full bg-red-500 text-white py-3 rounded-xl hover:bg-red-600 font-semibold">
                Log out
            </button>
        </form>
    </div>

    {{-- MAIN CONTENT --}}
    <div class="ml-56 flex-1 p-8">

        {{-- Header --}}
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">My Mentor</h1>
            <p class="text-gray-500 text-sm mt-1">Kelola program mentoring aktif Anda</p>
        </div>

        {{-- Mentor Cards --}}
        @if($mentors->isEmpty())
            <div class="bg-white rounded-2xl p-10 text-center shadow-sm mb-8">
                <p class="text-gray-400 font-medium">Belum ada mentor aktif</p>
                <p class="text-gray-400 text-sm mt-1">Booking sesi dengan mentor untuk memulai</p>
                <a href="/find-mentor"
                    class="inline-block mt-4 px-6 py-2 rounded-xl text-white text-sm font-semibold"
                    style="background-color: #6383FA;">
                    Cari Mentor
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-8">
                @foreach($mentors as $mentor)
                <div class="bg-white rounded-2xl p-6 shadow-sm">

                    {{-- Info Mentor --}}
                    <div class="flex items-center gap-4 mb-5">
                        <img src="{{ $mentor->photo ? asset('storage/' . $mentor->photo) : asset('images/default-avatar.png') }}"
                            class="w-14 h-14 rounded-full object-cover border-2 border-gray-100"
                            onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($mentor->name) }}&background=6383FA&color=fff'">
                        <div>
                            <h3 class="font-bold text-gray-800">{{ $mentor->name }}</h3>
                            <p class="text-gray-500 text-sm">{{ $mentor->category }}</p>
                            <div class="flex items-center gap-1 mt-1">
                                <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.957a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.37 2.448a1 1 0 00-.364 1.118l1.287 3.957c.3.921-.755 1.688-1.54 1.118l-3.37-2.448a1 1 0 00-1.175 0l-3.37 2.448c-.784.57-1.838-.197-1.54-1.118l1.287-3.957a1 1 0 00-.364-1.118L2.063 9.384c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.95-.69l1.286-3.957z"/>
                                </svg>
                                <span class="text-sm font-semibold text-gray-700">4.5</span>
                            </div>
                        </div>
                    </div>

                    {{-- Stats --}}
                    <div class="grid grid-cols-3 gap-2 mb-4">
                        <div class="text-center">
                            <p class="text-2xl font-bold text-gray-800">{{ $mentor->sessions_count }}</p>
                            <p class="text-xs text-gray-400">Sessions</p>
                        </div>
                        <div class="text-center">
                            <p class="text-2xl font-bold text-gray-800">{{ $mentor->hours_count }}</p>
                            <p class="text-xs text-gray-400">Hours</p>
                        </div>
                        <div class="text-center">
                            <p class="text-2xl font-bold text-gray-800">{{ $mentor->progress }}%</p>
                            <p class="text-xs text-gray-400">Progress</p>
                        </div>
                    </div>

                    {{-- Progress Bar --}}
                    <div class="mb-5">
                        <div class="flex justify-between mb-1">
                            <span class="text-xs text-gray-500">Learning Progress</span>
                            <span class="text-xs font-semibold text-gray-700">{{ $mentor->progress }}%</span>
                        </div>
                        <div class="w-full bg-gray-100 rounded-full h-2">
                            <div class="h-2 rounded-full transition-all"
                                style="width: {{ $mentor->progress }}%; background-color: #6383FA;">
                            </div>
                        </div>
                    </div>

                    {{-- Buttons --}}
                    <div class="grid grid-cols-2 gap-3">
                        @php
                            $bookingForChat = \App\Models\Booking::where('user_id', Auth::id())
                                ->where('mentor_id', $mentor->id)
                                ->where('status', 'accepted')
                                ->first();
                        @endphp
                        <a href="{{ $bookingForChat ? '/user/chat/'.$bookingForChat->id : '#' }}"
                            class="flex items-center justify-center gap-2 py-2.5 rounded-xl text-white text-sm font-semibold"
                            style="background-color: #6383FA;">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10c0 3.866-3.582 7-8 7a8.841 8.841 0 01-4.083-.98L2 17l1.338-3.123C2.493 12.767 2 11.434 2 10c0-3.866 3.582-7 8-7s8 3.134 8 7z" clip-rule="evenodd"/>
                            </svg>
                            Message
                        </a>
                        <a href="/schedule"
                            class="flex items-center justify-center gap-2 py-2.5 rounded-xl text-white text-sm font-semibold"
                            style="background-color: #6383FA;">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            Booking
                        </a>
                    </div>

                </div>
                @endforeach
            </div>
        @endif

        {{-- Session History --}}
        <div>
            <h2 class="text-xl font-bold text-gray-800 mb-4">Session History</h2>

            @if($sessions->isEmpty())
                <div class="bg-white rounded-2xl p-8 text-center shadow-sm">
                    <p class="text-gray-400 text-sm">Belum ada riwayat sesi</p>
                </div>
            @else
                <div class="flex flex-col gap-3">
                    @foreach($sessions as $session)
                    <div class="bg-white rounded-2xl px-6 py-4 shadow-sm flex items-center justify-between">
                        <div>
                            <h4 class="font-bold text-gray-800">{{ $session->title }}</h4>
                            <p class="text-gray-500 text-sm mt-0.5">
                                {{ $session->mentor ? $session->mentor->name : '-' }}
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-gray-800">
                                {{ $session->scheduled_at ? \Carbon\Carbon::parse($session->scheduled_at)->format('M d, Y') : '-' }}
                            </p>
                            <p class="text-gray-500 text-sm mt-0.5">{{ $session->duration ?? 1 }} hours</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>
</body>
</html>