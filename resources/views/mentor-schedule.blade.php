<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schedule - Mentora</title>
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
            <a href="/mentor/schedule" class="flex items-center gap-3 bg-white text-blue-600 px-4 py-3 rounded-xl font-semibold text-sm">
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
        <div class="flex gap-6">

            {{-- Left: Sessions --}}
            <div class="flex-1">
                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-gray-800">Schedule</h1>
                    <p class="text-gray-400 text-sm mt-1">Manage your mentoring sessions</p>
                </div>

                @if(session('success'))
                    <div class="bg-green-100 text-green-700 px-4 py-3 rounded-xl mb-4 text-sm font-medium">
                        {{ session('success') }}
                    </div>
                @endif

                @php
                    $today = now()->toDateString();
                    $todaySessions = $sessions->filter(function($s) use ($today) {
                        return $s->scheduled_at && \Carbon\Carbon::parse($s->scheduled_at)->toDateString() === $today;
                    });
                    $upcomingSessions = $sessions->filter(function($s) use ($today) {
                        return $s->scheduled_at && \Carbon\Carbon::parse($s->scheduled_at)->toDateString() > $today;
                    });
                    $completedSessions = $sessions->filter(function($s) {
                        return $s->status === 'completed';
                    });
                @endphp

                {{-- Today's Sessions --}}
                @if($todaySessions->isNotEmpty())
                <div class="mb-6">
                    <h2 class="text-sm font-bold text-gray-700 mb-3">Sessions for {{ now()->format('M j, Y') }}</h2>
                    <div class="flex flex-col gap-3">
                        @foreach($todaySessions as $session)
                        <div class="bg-white rounded-2xl p-5 shadow-sm">
                            <div class="flex items-center gap-4 mb-3">
                                @if($session->user && $session->user->photo)
                                    <img src="{{ asset('storage/'.$session->user->photo) }}" class="w-10 h-10 rounded-full object-cover">
                                @else
                                    <div class="w-10 h-10 rounded-full flex items-center justify-center text-white text-sm font-bold flex-shrink-0" style="background:#6383FA;">
                                        {{ strtoupper(substr($session->user->username ?? 'U', 0, 1)) }}
                                    </div>
                                @endif
                                <div class="flex-1">
                                    <div class="flex items-center justify-between">
                                        <p class="font-semibold text-gray-800 text-sm">{{ $session->title ?? 'Mentoring Session' }}</p>
                                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                                            {{ $session->status === 'completed' ? 'bg-green-100 text-green-600' : ($session->is_active ? 'bg-green-100 text-green-600' : 'bg-blue-100 text-blue-600') }}">
                                            {{ $session->status === 'completed' ? 'Completed' : ($session->is_active ? 'Live' : 'Upcoming') }}
                                        </span>
                                    </div>
                                    <p class="text-gray-400 text-xs mt-0.5">With {{ $session->user->username ?? 'Student' }}</p>
                                    @if($session->scheduled_at)
                                    <div class="flex items-center gap-1 mt-1 text-gray-400 text-xs">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm.5 5H11v6l5.25 3.15.75-1.23-4.5-2.67V7z"/></svg>
                                        {{ \Carbon\Carbon::parse($session->scheduled_at)->format('g:i A') }}
                                    </div>
                                    @endif
                                </div>
                            </div>

                            {{-- Tombol 3 state --}}
                            @if($session->status === 'completed')
                                <button class="w-full py-2.5 rounded-xl text-sm font-semibold text-gray-400 bg-gray-100 cursor-default" disabled>
                                    Completed
                                </button>
                            @elseif($session->is_active)
                                <button onclick="openSessionModal({{ $session->id }}, '{{ addslashes($session->title ?? 'Mentoring Session') }}', '{{ addslashes($session->user->username ?? 'Student') }}', true, '{{ $session->meeting_link }}')"
                                    class="w-full py-2.5 rounded-xl text-sm font-semibold text-white hover:opacity-90 transition" style="background:#16a34a;">
                                    Sesi Sedang Aktif - Kelola Sesi
                                </button>
                            @else
                                <button onclick="openSessionModal({{ $session->id }}, '{{ addslashes($session->title ?? 'Mentoring Session') }}', '{{ addslashes($session->user->username ?? 'Student') }}', false, '')"
                                    class="w-full py-2.5 rounded-xl text-sm font-semibold text-white hover:opacity-90 transition" style="background:#6383FA;">
                                    Start Session
                                </button>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Upcoming Sessions --}}
                <div class="mb-6">
                    <h2 class="text-sm font-bold text-gray-700 mb-3">Upcoming Sessions</h2>
                    @if($upcomingSessions->isEmpty())
                        <div class="bg-white rounded-2xl p-10 text-center shadow-sm">
                            <svg class="w-12 h-12 mx-auto mb-3 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <p class="text-gray-400 font-medium text-sm">Belum ada sesi mendatang</p>
                        </div>
                    @else
                        <div class="flex flex-col gap-3">
                            @foreach($upcomingSessions as $session)
                            <div class="bg-white rounded-2xl p-5 shadow-sm flex items-center gap-4">
                                @if($session->user && $session->user->photo)
                                    <img src="{{ asset('storage/'.$session->user->photo) }}" class="w-10 h-10 rounded-full object-cover flex-shrink-0">
                                @else
                                    <div class="w-10 h-10 rounded-full flex items-center justify-center text-white text-sm font-bold flex-shrink-0" style="background:#6383FA;">
                                        {{ strtoupper(substr($session->user->username ?? 'U', 0, 1)) }}
                                    </div>
                                @endif
                                <div class="flex-1">
                                    <p class="font-semibold text-gray-800 text-sm">{{ $session->title ?? 'Mentoring Session' }}</p>
                                    <p class="text-gray-400 text-xs mt-0.5">With {{ $session->user->username ?? 'Student' }}</p>
                                </div>
                                @if($session->scheduled_at)
                                <div class="text-right">
                                    <p class="text-xs font-semibold text-gray-600">
                                        @if(\Carbon\Carbon::parse($session->scheduled_at)->isToday())
                                            Today
                                        @elseif(\Carbon\Carbon::parse($session->scheduled_at)->isTomorrow())
                                            Tomorrow ({{ \Carbon\Carbon::parse($session->scheduled_at)->format('M j') }})
                                        @else
                                            {{ \Carbon\Carbon::parse($session->scheduled_at)->format('M j, Y') }}
                                        @endif
                                    </p>
                                    <p class="text-xs text-gray-400 mt-0.5">{{ \Carbon\Carbon::parse($session->scheduled_at)->format('g:i A') }}</p>
                                </div>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Completed Sessions --}}
                @if($completedSessions->isNotEmpty())
                <div>
                    <h2 class="text-sm font-bold text-gray-700 mb-3">Completed Sessions</h2>
                    <div class="flex flex-col gap-3">
                        @foreach($completedSessions->take(5) as $session)
                        <div class="bg-white rounded-2xl p-5 shadow-sm flex items-center gap-4">
                            @if($session->user && $session->user->photo)
                                <img src="{{ asset('storage/'.$session->user->photo) }}" class="w-10 h-10 rounded-full object-cover flex-shrink-0">
                            @else
                                <div class="w-10 h-10 rounded-full flex items-center justify-center text-white text-sm font-bold flex-shrink-0" style="background:#6383FA;">
                                    {{ strtoupper(substr($session->user->username ?? 'U', 0, 1)) }}
                                </div>
                            @endif
                            <div class="flex-1">
                                <p class="font-semibold text-gray-800 text-sm">{{ $session->title ?? 'Mentoring Session' }}</p>
                                <p class="text-gray-400 text-xs mt-0.5">With {{ $session->user->username ?? 'Student' }}</p>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-600">Completed</span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            {{-- Right: Calendar + Stats --}}
            <div class="w-64 flex-shrink-0">
                <div class="bg-white rounded-2xl p-5 shadow-sm mb-4">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-2 text-sm font-semibold text-gray-700">
                            <svg class="w-4 h-4" style="color:#6383FA" fill="currentColor" viewBox="0 0 24 24"><path d="M20 3h-1V1h-2v2H7V1H5v2H4c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 18H4V8h16v13z"/></svg>
                            <span id="calendarTitle"></span>
                        </div>
                        <div class="flex gap-1">
                            <button onclick="changeMonth(-1)" class="w-6 h-6 rounded flex items-center justify-center hover:bg-gray-100 text-gray-400 text-xs">‹</button>
                            <button onclick="changeMonth(1)"  class="w-6 h-6 rounded flex items-center justify-center hover:bg-gray-100 text-gray-400 text-xs">›</button>
                        </div>
                    </div>
                    <div class="grid grid-cols-7 mb-1">
                        @foreach(['S','M','T','W','T','F','S'] as $d)
                        <div class="text-center text-xs text-gray-400 font-medium py-1">{{ $d }}</div>
                        @endforeach
                    </div>
                    <div id="calendarDays" class="grid grid-cols-7 gap-y-1"></div>
                </div>

                <div class="bg-white rounded-2xl p-5 shadow-sm">
                    <h3 class="text-sm font-bold text-gray-700 mb-4">This Week</h3>
                    @php
                        $thisWeekSessions = $sessions->filter(function($s) {
                            if (!$s->scheduled_at) return false;
                            $date = \Carbon\Carbon::parse($s->scheduled_at);
                            return $date->between(now()->startOfWeek(), now()->endOfWeek());
                        });
                        $thisWeekCount = $thisWeekSessions->count();
                        $thisWeekHours = $thisWeekSessions->sum('duration');
                    @endphp
                    <div class="flex flex-col gap-3">
                        <div class="flex justify-between items-center">
                            <span class="text-xs text-gray-400">Sessions</span>
                            <span class="text-xs font-bold text-gray-700">{{ $thisWeekCount }}</span>
                        </div>
                        <div class="h-px bg-gray-100"></div>
                        <div class="flex justify-between items-center">
                            <span class="text-xs text-gray-400">Total Hours</span>
                            <span class="text-xs font-bold text-gray-700">{{ $thisWeekHours ?? 0 }}</span>
                        </div>
                        <div class="h-px bg-gray-100"></div>
                        <div class="flex justify-between items-center">
                            <span class="text-xs text-gray-400">Revenue</span>
                            <span class="text-xs font-bold text-gray-700">-</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Session Modal --}}
    <div id="sessionModal" class="hidden fixed inset-0 z-50 flex items-center justify-center" style="background:rgba(0,0,0,0.5);">
        <div class="bg-white rounded-2xl p-8 w-full max-w-md mx-4 relative">
            <button onclick="closeSessionModal()" class="absolute top-6 right-6 text-gray-400 hover:text-gray-600 text-xl leading-none">&times;</button>

            <div class="flex items-center gap-3 mb-1">
                <svg class="w-6 h-6" style="color:#6383FA" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.069A1 1 0 0121 8.868v6.264a1 1 0 01-1.447.894L15 14M3 8a2 2 0 012-2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V8z"/></svg>
                <h3 class="text-lg font-bold text-gray-800">Start Active Session</h3>
            </div>
            <p class="text-gray-400 text-sm mb-5">Kelola link kelas virtual bimbingan Anda</p>

            <div class="flex items-center justify-between bg-blue-50 rounded-xl p-4 mb-5">
                <div class="flex items-center gap-3">
                    <div id="modalAvatar" class="w-10 h-10 rounded-full flex items-center justify-center text-white text-sm font-bold flex-shrink-0" style="background:#6383FA;"></div>
                    <div>
                        <p id="modalTitle" class="font-semibold text-gray-800 text-sm"></p>
                        <p id="modalStudent" class="text-gray-400 text-xs"></p>
                    </div>
                </div>
                <span id="modalBadge" class="px-2.5 py-1 rounded-full text-xs font-semibold"></span>
            </div>

            {{-- View: Belum aktif --}}
            <div id="viewActivate">
                <form id="activateForm" method="POST">
                    @csrf
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Link Google Meet Sesi *</label>
                    <div class="flex items-center border border-gray-200 rounded-xl px-4 py-3 gap-3 mb-5">
                        <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.069A1 1 0 0121 8.868v6.264a1 1 0 01-1.447.894L15 14M3 8a2 2 0 012-2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V8z"/></svg>
                        <input type="text" name="meeting_link" required placeholder="https://meet.google.com/xxx-xxxx-xxx"
                            class="flex-1 text-sm focus:outline-none text-gray-700">
                    </div>
                    <button type="submit" class="w-full py-3 rounded-xl text-white font-bold text-sm hover:opacity-90 transition" style="background:#6383FA;">
                        Aktifkan & Kirim Link Sesi
                    </button>
                </form>
            </div>

            {{-- View: Live --}}
            <div id="viewLive" class="hidden">
                <div class="bg-green-50 border border-green-200 rounded-xl p-4 mb-4 text-center">
                    <p class="text-green-700 font-bold text-sm">● Sesi Berlangsung (Live)</p>
                    <p class="text-green-600 text-xs mt-1">Sesi Bimbingan Aktif. Mahasiswa telah dinotifikasi.</p>
                </div>
                <div class="flex items-center gap-2 border border-gray-200 rounded-xl px-4 py-3 mb-4">
                    <span id="liveLinkText" class="flex-1 text-sm text-gray-600 truncate"></span>
                    <button type="button" onclick="copyLink()" class="flex items-center gap-1 text-sm font-semibold flex-shrink-0" style="color:#6383FA;">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                        Salin
                    </button>
                </div>
                <a id="joinMeetBtn" href="#" target="_blank" class="block text-center w-full py-3 rounded-xl text-white font-bold text-sm mb-3 hover:opacity-90 transition" style="background:#3B82F6;">
                    Join Google Meet
                </a>
                <form id="completeForm" method="POST">
                    @csrf
                    <button type="submit" onclick="return confirm('Selesaikan sesi ini?')" class="w-full py-3 rounded-xl text-white font-bold text-sm hover:opacity-90 transition" style="background:#EF4444;">
                        Selesaikan Sesi (Selesai)
                    </button>
                </form>
            </div>
        </div>
    </div>

<script>
    let currentDate = new Date();

    function renderCalendar() {
        const year  = currentDate.getFullYear();
        const month = currentDate.getMonth();
        const today = new Date();
        const monthNames = ['January','February','March','April','May','June',
                            'July','August','September','October','November','December'];
        document.getElementById('calendarTitle').textContent = monthNames[month] + ' ' + year;
        const firstDay = new Date(year, month, 1).getDay();
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        let html = '';
        for (let i = 0; i < firstDay; i++) html += '<div></div>';
        for (let d = 1; d <= daysInMonth; d++) {
            const isToday = d === today.getDate() && month === today.getMonth() && year === today.getFullYear();
            html += `<div class="flex items-center justify-center text-xs py-1 rounded-full cursor-pointer
                ${isToday ? 'text-white font-bold' : 'text-gray-600 hover:bg-gray-100'}"
                style="${isToday ? 'background:#6383FA;' : ''}">${d}</div>`;
        }
        document.getElementById('calendarDays').innerHTML = html;
    }
    function changeMonth(dir) {
        currentDate.setMonth(currentDate.getMonth() + dir);
        renderCalendar();
    }
    renderCalendar();

    function openSessionModal(id, title, studentName, isActive, meetingLink) {
        document.getElementById('modalTitle').textContent = title;
        document.getElementById('modalStudent').textContent = 'With ' + studentName;
        document.getElementById('modalAvatar').textContent = studentName.charAt(0).toUpperCase();
        document.getElementById('activateForm').action = '/mentor/session/' + id + '/activate';
        document.getElementById('completeForm').action = '/mentor/session/' + id + '/complete';

        if (isActive) {
            document.getElementById('modalBadge').textContent = 'Live';
            document.getElementById('modalBadge').className = 'px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-600';
            document.getElementById('viewActivate').classList.add('hidden');
            document.getElementById('viewLive').classList.remove('hidden');
            document.getElementById('liveLinkText').textContent = meetingLink;
            document.getElementById('joinMeetBtn').href = meetingLink;
        } else {
            document.getElementById('modalBadge').textContent = 'Upcoming';
            document.getElementById('modalBadge').className = 'px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-600';
            document.getElementById('viewActivate').classList.remove('hidden');
            document.getElementById('viewLive').classList.add('hidden');
        }

        document.getElementById('sessionModal').classList.remove('hidden');
        document.getElementById('sessionModal').classList.add('flex');
    }

    function closeSessionModal() {
        document.getElementById('sessionModal').classList.add('hidden');
        document.getElementById('sessionModal').classList.remove('flex');
    }

    function copyLink() {
        const text = document.getElementById('liveLinkText').textContent;
        navigator.clipboard.writeText(text);
    }
</script>
</body>
</html>