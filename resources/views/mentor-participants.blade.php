@php
    echo 'view loaded';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Participants - Mentora</title>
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
            <a href="/mentor/participants" class="flex items-center gap-3 bg-white text-blue-600 px-4 py-3 rounded-xl font-semibold text-sm">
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
   <div style="margin-left:150px; padding:24px; box-sizing:border-box; width:calc(100vw - 224px);">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">My Participants</h1>
            <p class="text-gray-400 text-sm mt-1">Track progress and manage your mentees</p>
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-4 gap-4 mb-8">
            <div class="bg-white rounded-2xl p-5 shadow-sm">
                <div class="w-9 h-9 rounded-xl flex items-center justify-center mb-3" style="background:#EEF2FF;">
                    <svg class="w-5 h-5" style="color:#6383FA" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <p class="text-2xl font-bold text-gray-800">{{ $activeParticipants }}</p>
                <p class="text-gray-400 text-sm mt-1">Active Participants</p>
            </div>
            <div class="bg-white rounded-2xl p-5 shadow-sm">
                <div class="w-9 h-9 rounded-xl flex items-center justify-center mb-3" style="background:#E8F5E9;">
                    <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                </div>
                <p class="text-2xl font-bold text-gray-800">{{ $averageProgress }}%</p>
                <p class="text-gray-400 text-sm mt-1">Progress</p>
            </div>
            <div class="bg-white rounded-2xl p-5 shadow-sm">
                <div class="w-9 h-9 rounded-xl flex items-center justify-center mb-3" style="background:#FFF3E0;">
                    <svg class="w-5 h-5 text-orange-400" fill="currentColor" viewBox="0 0 24 24"><path d="M20 3h-1V1h-2v2H7V1H5v2H4c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 18H4V8h16v13z"/></svg>
                </div>
                <p class="text-2xl font-bold text-gray-800">{{ $totalSessions }}</p>
                <p class="text-gray-400 text-sm mt-1">Total Sessions</p>
            </div>
            <div class="bg-white rounded-2xl p-5 shadow-sm">
                <div class="w-9 h-9 rounded-xl flex items-center justify-center mb-3" style="background:#FFF8E1;">
                    <svg class="w-5 h-5 text-yellow-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                </div>
                <p class="text-2xl font-bold text-gray-800">{{ $averageRating }}</p>
                <p class="text-gray-400 text-sm mt-1">Average Rating</p>
            </div>
        </div>

        @if($bookings->isEmpty())
            <div class="bg-white rounded-2xl shadow-sm" style="height:400px; display:flex; align-items:center; justify-content:center;">
                <div class="flex flex-col items-center gap-3">
                    <svg class="w-14 h-14 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <p class="text-gray-400 font-medium">Belum ada peserta</p>
                </div>
            </div>
        @else

            <div class="grid grid-cols-2 gap-5">
            @foreach($bookings as $booking)
            @php
                $totalB = \App\Models\UserSession::where('user_id', $booking->user_id)
                    ->where('mentor_id', $mentor->id)
                    ->whereNotNull('scheduled_at')->count();
                $completedB = \App\Models\UserSession::where('user_id', $booking->user_id)
                    ->where('mentor_id', $mentor->id)
                    ->where('status', 'completed')->count();
                $progress = $totalB > 0 ? round(($completedB / $totalB) * 100) : 0;
                $nextSession = \App\Models\UserSession::where('user_id', $booking->user_id)
                    ->where('mentor_id', $mentor->id)
                    ->where('status', 'upcoming')
                    ->whereNotNull('scheduled_at')
                    ->orderBy('scheduled_at')->first();
                $circumference = 2 * 3.14159 * 36;
                $offset = $circumference - ($progress / 100) * $circumference;
            @endphp
            <div class="bg-white rounded-2xl p-6 shadow-sm">
                {{-- Header --}}
                <div class="flex items-center gap-4 mb-5">
                    @if($booking->user && $booking->user->photo)
                        <img src="{{ asset('storage/'.$booking->user->photo) }}" class="w-12 h-12 rounded-full object-cover flex-shrink-0">
                    @else
                        <div class="w-12 h-12 rounded-full flex items-center justify-center text-white font-bold flex-shrink-0" style="background:#6383FA;">
                            {{ strtoupper(substr($booking->user->username ?? 'U', 0, 1)) }}
                        </div>
                    @endif
                    <div class="flex-1">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="font-bold text-gray-800">{{ $booking->user->username ?? 'User' }}</p>
                                <p class="text-gray-400 text-xs">{{ $booking->package ?? $booking->title }}</p>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-600">Active</span>
                        </div>
                    </div>
                </div>

                {{-- Progress + Stats --}}
                <div class="flex gap-4 mb-4">
                    {{-- Donut --}}
                    <div class="flex-shrink-0 flex items-center justify-center w-24 h-24 relative">
                        <svg class="w-24 h-24 -rotate-90" viewBox="0 0 88 88">
                            <circle cx="44" cy="44" r="36" fill="none" stroke="#EEF2FF" stroke-width="10"/>
                            <circle cx="44" cy="44" r="36" fill="none" stroke="#6383FA" stroke-width="10"
                                stroke-dasharray="{{ $circumference }}"
                                stroke-dashoffset="{{ $offset }}"
                                stroke-linecap="round"/>
                        </svg>
                        <span class="absolute text-sm font-bold text-blue-500">{{ $progress }}%</span>
                    </div>

                    {{-- Stats --}}
                    <div class="flex-1 flex flex-col gap-2">
                        <div class="bg-gray-50 rounded-xl p-3">
                            <p class="text-xs text-gray-400">Sessions</p>
                            <p class="font-bold text-gray-800 text-sm">{{ $completedB }}/{{ $totalB }}</p>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-3">
                            <p class="text-xs text-gray-400">Attendance</p>
                            <p class="font-bold text-green-500 text-sm">100%</p>
                        </div>
                    </div>
                </div>

                {{-- Progress Status --}}
                <div class="bg-gray-50 rounded-xl p-3 mb-4">
                    <p class="text-xs text-gray-400">Progress Status</p>
                    <p class="font-bold text-gray-800 text-sm">{{ $progress }}% Complete</p>
                </div>

                {{-- Next Session --}}
                <div class="rounded-xl p-3 mb-4" style="background:#EEF2FF;">
                    <p class="text-xs text-gray-400">Next Session</p>
                    <p class="font-bold text-gray-800 text-sm">
                        @if($nextSession && $nextSession->scheduled_at)
                            @if(\Carbon\Carbon::parse($nextSession->scheduled_at)->isToday())
                                Today, {{ \Carbon\Carbon::parse($nextSession->scheduled_at)->format('g:i A') }}
                            @elseif(\Carbon\Carbon::parse($nextSession->scheduled_at)->isTomorrow())
                                Tomorrow, {{ \Carbon\Carbon::parse($nextSession->scheduled_at)->format('g:i A') }}
                            @else
                                {{ \Carbon\Carbon::parse($nextSession->scheduled_at)->format('M j, g:i A') }}
                            @endif
                        @else
                            Not scheduled
                        @endif
                    </p>
                </div>

                {{-- Buttons --}}
                <div class="flex gap-3">
                    <a href="/mentor/participants/{{ $booking->id }}/chat"
                        class="flex-1 flex items-center justify-center gap-2 py-2.5 rounded-xl text-white text-sm font-semibold hover:opacity-90 transition"
                        style="background:#6383FA;">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                        Message
                    </a>
                    <a href="/mentor/participants/{{ $booking->id }}/progress"
                        class="flex-1 flex items-center justify-center gap-2 py-2.5 rounded-xl text-sm font-semibold border-2 hover:bg-gray-50 transition"
                        style="color:#6383FA; border-color:#6383FA;">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        Progress
                    </a>
                </div>
            </div>
            @endforeach
            </div>
        @endif
    </div>
</body>
</html>