<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mentor - Mentora</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>* { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-gray-100 min-h-screen flex">

    {{-- Sidebar --}}
    <div class="w-56 min-h-screen flex flex-col p-6 fixed" style="background-color:#6383FA;">
        {{-- Logo --}}
        <div class="flex justify-center mb-10">
            <img src="{{ asset('logo.png') }}" class="w-36 object-contain" style="filter:brightness(10);">
        </div>

        {{-- Nav --}}
        <nav class="flex flex-col gap-1 flex-1">
            <a href="/mentor/dashboard" class="flex items-center gap-3 bg-white text-blue-600 px-4 py-3 rounded-xl font-semibold text-sm">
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
            <button type="submit" class="w-full bg-red-500 text-white py-3 rounded-xl hover:bg-red-600 font-semibold text-sm">
                Log out
            </button>
        </form>
    </div>

    {{-- Main --}}
    <div class="ml-56 flex-1 p-8">

        {{-- Header --}}
        <div class="flex justify-between items-start mb-8">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Welcome back, {{ $user->username }}!</h1>
                <p class="text-gray-400 text-sm mt-1">You have {{ $upcomingSessions ?? 0 }} sessions scheduled today</p>
            </div>
            @php $mentorData = \App\Models\Mentor::where('user_id', $user->id)->first(); @endphp
            <a href="/mentor/edit-profile" class="block w-16 h-16 rounded-full overflow-hidden hover:opacity-90 transition">
                @if($mentorData && $mentorData->photo)
                    <img src="{{ asset('storage/'.$mentorData->photo) }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center text-white font-bold" style="background:#6383FA;">
                        {{ strtoupper(substr($user->username, 0, 1)) }}
                    </div>
                @endif
            </a>
        </div>

        {{-- Stats Cards --}}
        <div class="grid grid-cols-4 gap-4 mb-8">
            <div class="bg-white rounded-2xl p-5 shadow-sm">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3" style="background:#EEF2FF;">
                    <svg class="w-5 h-5" style="color:#6383FA" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <p class="text-2xl font-bold text-gray-800">{{ $activeParticipants ?? 0 }}</p>
                <p class="text-gray-400 text-sm mt-1">Active Participants</p>
            </div>
            <div class="bg-white rounded-2xl p-5 shadow-sm">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3" style="background:#FFF3E0;">
                    <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                </div>
                <p class="text-2xl font-bold text-gray-800">{{ $pendingRequests ?? 0 }}</p>
                <p class="text-gray-400 text-sm mt-1">Pending Requests</p>
            </div>
            <div class="bg-white rounded-2xl p-5 shadow-sm">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3" style="background:#E8F5E9;">
                    <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <p class="text-2xl font-bold text-gray-800">{{ $totalUpcoming ?? 0 }}</p>
                <p class="text-gray-400 text-sm mt-1">Upcoming Sessions</p>
            </div>
            <div class="bg-white rounded-2xl p-5 shadow-sm">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3" style="background:#FFF8E1;">
                    <svg class="w-5 h-5 text-yellow-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                </div>
                <p class="text-2xl font-bold text-gray-800">{{ $averageRating ?? '0.0' }}</p>
                <p class="text-gray-400 text-sm mt-1">Average Rating</p>
            </div>
        </div>

    {{-- Bottom 2 Columns --}}
    <div style="display:grid; grid-template-columns:1fr 1fr; gap:24px;">

        {{-- Incoming Requests --}}
        <div class="bg-white rounded-2xl p-6 shadow-sm">
            <div class="flex items-center gap-3 mb-5">
                <h2 class="font-bold text-gray-800">Incoming Requests</h2>
                <span class="px-2.5 py-1 rounded-full text-xs font-bold text-white" style="background:#6383FA;">
                    {{ $pendingRequests }} New
                </span>
            </div>

            @if($requests->count() > 0)
                <div class="flex flex-col gap-4">
                    @foreach($requests as $req)
                    <div class="pb-4 border-b border-gray-100 last:border-0 last:pb-0">
                        <div class="flex items-start gap-3 mb-3">
                            @if($req->user && $req->user->photo)
                                <img src="{{ asset('storage/'.$req->user->photo) }}" class="w-9 h-9 rounded-full object-cover flex-shrink-0">
                            @else
                                <div class="w-9 h-9 rounded-full flex items-center justify-center text-white text-xs font-bold flex-shrink-0" style="background:#6383FA;">
                                    {{ strtoupper(substr($req->user->username ?? 'U', 0, 2)) }}
                                </div>
                            @endif
                            <div>
                                <p class="font-semibold text-gray-800 text-sm">{{ $req->user->username ?? 'User' }}</p>
                                <p class="text-gray-400 text-xs mt-0.5">{{ $req->title }}</p>
                                @if($req->message)
                                <p class="text-gray-400 text-xs mt-0.5 italic">{{ $req->message }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="flex gap-2 ml-12">
                            <form method="POST" action="/booking/{{ $req->id }}/accept">
                                @csrf
                                <button type="submit" class="flex items-center gap-1.5 px-4 py-2 rounded-xl text-white text-xs font-semibold hover:opacity-90 transition" style="background:#6383FA;">
                                    ✓ Accept
                                </button>
                            </form>
                            <form method="POST" action="/booking/{{ $req->id }}/decline">
                                @csrf
                                <button type="submit" class="flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-semibold border border-gray-200 text-gray-500 hover:bg-gray-50 transition">
                                    ✕ Decline
                                </button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8 text-gray-400">
                    <p class="text-sm">Belum ada permintaan masuk</p>
                </div>
            @endif
        </div>

        {{-- Today's Schedule --}}
        <div class="bg-white rounded-2xl p-6 shadow-sm">
            <h2 class="font-bold text-gray-800 mb-5">Today's Schedule</h2>

            @if($todaySessions->count() > 0)
                <div class="flex flex-col gap-4">
                    @foreach($todaySessions as $session)
                    <div class="flex gap-3 items-start pb-4 border-b border-gray-100 last:border-0 last:pb-0">
                        <div class="w-9 h-9 rounded-full flex items-center justify-center flex-shrink-0" style="background:#EEF2FF;">
                            <svg class="w-4 h-4" style="color:#6383FA" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800 text-sm">{{ $session->title }}</p>
                            <p class="text-gray-400 text-xs mt-0.5">{{ $session->user->username ?? '' }} — Video Call ({{ $session->duration ?? 1 }} hour)</p>
                            <p class="text-gray-400 text-xs mt-0.5">{{ \Carbon\Carbon::parse($session->scheduled_at)->format('h:i A') }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8 text-gray-400">
                    <p class="text-sm">Tidak ada sesi hari ini</p>
                </div>
            @endif

            <a href="/mentor/schedule" class="block text-center text-sm font-semibold mt-5" style="color:#6383FA;">
                View Full Calendar →
            </a>
        </div>

    </div>
    </div>
</body>
</html>