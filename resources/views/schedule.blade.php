<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schedule - Mentora</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex">

    {{-- Sidebar --}}
    <div class="w-56 min-h-screen flex flex-col p-6 fixed" style="background-color: #6383FA;">
        <div class="flex justify-center mb-10">
            <img src="{{ asset('logo.png') }}" class="w-36 object-contain" style="filter: brightness(10);">
        </div>
        <nav class="flex flex-col gap-1 flex-1">
            <a href="/dashboard" class="flex items-center gap-3 text-white px-4 py-3 rounded-xl hover:bg-blue-500">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M3 3h8v8H3zm0 10h8v8H3zm10-10h8v8h-8zm0 10h8v8h-8z"/></svg>
                Dashboard
            </a>
            <a href="/find-mentor" class="flex items-center gap-3 text-white px-4 py-3 rounded-xl hover:bg-blue-500">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
                Find Mentor
            </a>
            <a href="/my-mentor" class="flex items-center gap-3 text-white px-4 py-3 rounded-xl hover:bg-blue-500">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/></svg>
                My Mentor
            </a>
            <a href="/schedule" class="flex items-center gap-3 bg-white text-blue-600 px-4 py-3 rounded-xl font-semibold">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67V7z"/></svg>
                Schedule
            </a>
            <a href="/history" class="flex items-center gap-3 text-white px-4 py-3 rounded-xl hover:bg-blue-500">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M13 3a9 9 0 0 0-9 9H1l3.89 3.89.07.14L9 12H6c0-3.87 3.13-7 7-7s7 3.13 7 7-3.13 7-7 7c-1.93 0-3.68-.79-4.94-2.06l-1.42 1.42A8.954 8.954 0 0 0 13 21a9 9 0 0 0 0-18zm-1 5v5l4.28 2.54.72-1.21-3.5-2.08V8H12z"/></svg>
                History
            </a>
        </nav>
        <form method="POST" action="/logout" class="mt-auto">
            @csrf
            <button type="submit" class="w-full bg-red-500 text-white py-3 rounded-xl hover:bg-red-600 font-semibold">Log out</button>
        </form>
    </div>

    {{-- Main Content --}}
    <div class="ml-56 flex-1 p-8">

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Schedule</h1>
            <p class="text-gray-500 text-sm mt-1">Kelola sesi mentoring Anda yang akan datang</p>
        </div>

        @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-3 rounded-xl mb-4 text-sm font-medium">
            {{ session('success') }}
        </div>
        @endif

        <div class="flex gap-6">

            {{-- Kiri: Session Cards --}}
            <div class="flex-1">

                {{-- Upcoming Header + Booking Button --}}
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-lg font-bold text-gray-800">Upcoming Sessions</h2>
                    <a href="/find-mentor"
                        class="flex items-center gap-2 px-4 py-2.5 rounded-xl text-white text-sm font-semibold"
                        style="background-color: #6383FA;">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Booking Jadwal Mentor
                    </a>
                </div>

                {{-- Session List (sudah dijadwalkan) --}}
                @forelse($sessions as $session)
                @php
                    $scheduledAt = \Carbon\Carbon::parse($session->scheduled_at);
                    $endTime     = $scheduledAt->copy()->addHours($session->duration ?? 1);
                    $isToday     = $scheduledAt->isToday();
                    $isTomorrow  = $scheduledAt->isTomorrow();
                @endphp

                <div class="bg-white rounded-2xl p-5 shadow-sm mb-4">
                    <div class="flex gap-4">
                        <img src="{{ $session->mentor && $session->mentor->photo ? asset('storage/' . $session->mentor->photo) : 'https://ui-avatars.com/api/?name=' . urlencode($session->mentor->name ?? 'M') . '&background=6383FA&color=fff' }}"
                            class="w-12 h-12 rounded-full object-cover flex-shrink-0 mt-1">
                        <div class="flex-1">
                            <div class="flex justify-between items-start mb-1">
                                <div>
                                    <h3 class="font-bold text-gray-800">{{ $session->title }}</h3>
                                    <p class="text-sm font-medium" style="color: #6383FA;">
                                        With {{ $session->mentor->name ?? '-' }}
                                    </p>
                                </div>
                                @if($isToday)
                                    <span class="text-xs font-semibold px-3 py-1 rounded-full" style="background-color: #EEF2FF; color: #6383FA;">Today</span>
                                @elseif($isTomorrow)
                                    <span class="text-xs font-semibold px-3 py-1 rounded-full" style="background-color: #F3E8FF; color: #9333EA;">Tomorrow</span>
                                @else
                                    <span class="text-xs font-semibold px-3 py-1 rounded-full bg-gray-100 text-gray-500">{{ $scheduledAt->format('d M') }}</span>
                                @endif
                            </div>
                            <div class="flex items-center gap-5 text-gray-500 text-sm mt-2 mb-4">
                                <span class="flex items-center gap-1.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                    {{ $scheduledAt->format('h:i A') }} - {{ $endTime->format('h:i A') }}
                                </span>
                                <span class="flex items-center gap-1.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    {{ $session->duration ?? 1 }} hours
                                </span>
                                <span class="flex items-center gap-1.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.069A1 1 0 0121 8.868v6.264a1 1 0 01-1.447.894L15 14M3 8a2 2 0 012-2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V8z"/></svg>
                                    video call
                                </span>
                            </div>
                            <div class="flex gap-3">
                                @if($session->is_active && $session->meeting_link)
                                    <a href="{{ $session->meeting_link }}" target="_blank"
                                        class="px-5 py-2 rounded-xl text-white text-sm font-semibold hover:opacity-90 transition"
                                        style="background-color: #16a34a;">
                                        🟢 Join Meeting
                                    </a>
                                @else
                                    <button disabled
                                        class="px-5 py-2 rounded-xl text-sm font-semibold bg-gray-100 text-gray-400 cursor-not-allowed">
                                        Belum Dimulai
                                    </button>
                                @endif
                                <button onclick="openReschedule({{ $session->id }})" class="px-5 py-2 rounded-xl text-sm font-semibold border-2 text-gray-600" style="border-color: #d1d5db;">Reschedule</button>
                                <form method="POST" action="/schedule/{{ $session->id }}/cancel" class="inline">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="px-5 py-2 rounded-xl text-sm font-semibold border-2 text-red-500" style="border-color: #fca5a5;" onclick="return confirm('Batalkan sesi ini?')">Cancel</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                @empty
                <div class="bg-white rounded-2xl p-10 text-center shadow-sm mb-4">
                    <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <p class="text-gray-400 font-medium">Belum ada jadwal mendatang</p>
                </div>
                @endforelse

                {{-- Sesi Belum Dijadwalkan --}}
                @if(isset($unscheduled) && $unscheduled->count() > 0)
                <div class="mt-6">
                    <h2 class="text-lg font-bold text-gray-800 mb-4">Sesi Belum Dijadwalkan</h2>
                    @foreach($unscheduled as $us)
                    <div class="bg-white rounded-2xl p-5 shadow-sm mb-4">
                        <div class="flex gap-4">
                            <img src="{{ $us->mentor && $us->mentor->photo ? asset('storage/'.$us->mentor->photo) : 'https://ui-avatars.com/api/?name='.urlencode($us->mentor->name ?? 'M').'&background=6383FA&color=fff' }}"
                                class="w-12 h-12 rounded-full object-cover flex-shrink-0 mt-1">
                            <div class="flex-1">
                                <div class="flex justify-between items-start mb-3">
                                    <div>
                                        <h3 class="font-bold text-gray-800">{{ $us->title }}</h3>
                                        <p class="text-sm font-medium" style="color:#6383FA;">With {{ $us->mentor->name ?? '-' }}</p>
                                    </div>
                                    <span class="text-xs font-semibold px-3 py-1 rounded-full bg-yellow-100 text-yellow-600">Belum dijadwalkan</span>
                                </div>
                                <form method="POST" action="/schedule/{{ $us->id }}/set" class="flex items-center gap-3">
                                    @csrf
                                    <input type="datetime-local" name="scheduled_at" required
                                        min="{{ now()->format('Y-m-d\TH:i') }}"
                                        class="flex-1 px-4 py-2 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-blue-400">
                                    <button type="submit" class="px-4 py-2 rounded-xl text-white text-sm font-semibold hover:opacity-90" style="background:#6383FA;">
                                        Set Jadwal
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif

            </div>

            {{-- Kanan: Ringkasan --}}
            <div class="w-52 flex-shrink-0">
                <div class="bg-white rounded-2xl p-5 shadow-sm">
                    <h3 class="font-bold text-gray-800 mb-4">Ringkasan</h3>
                    <div class="flex flex-col gap-3">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-500 text-sm">Minggu ini</span>
                            <span class="font-bold text-sm" style="color: #6383FA;">{{ $thisWeek }} Sesi</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-500 text-sm">Bulan ini</span>
                            <span class="font-bold text-sm" style="color: #9333EA;">{{ $thisMonth }} Sesi</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-500 text-sm">Total Waktu</span>
                            <span class="font-bold text-sm text-red-500">{{ $totalTime }} Jam</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    {{-- Modal Reschedule --}}
    <div id="rescheduleModal" class="fixed inset-0 z-50 hidden items-center justify-center" style="background:rgba(0,0,0,0.5);">
        <div class="bg-white rounded-2xl p-6 w-full max-w-sm mx-4">
            <h3 class="font-bold text-gray-800 mb-4">Reschedule Sesi</h3>
            <form id="rescheduleForm" method="POST">
                @csrf
                <input type="datetime-local" name="scheduled_at" required
                    min="{{ now()->format('Y-m-d\TH:i') }}"
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-blue-400 mb-4">
                <div class="flex gap-3">
                    <button type="button" onclick="closeReschedule()"
                        class="flex-1 py-2.5 rounded-xl border border-gray-200 text-sm font-semibold text-gray-500">
                        Batal
                    </button>
                    <button type="submit"
                        class="flex-1 py-2.5 rounded-xl text-white text-sm font-semibold"
                        style="background:#6383FA;">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
    function openReschedule(id) {
        document.getElementById('rescheduleModal').classList.remove('hidden');
        document.getElementById('rescheduleModal').classList.add('flex');
        document.getElementById('rescheduleForm').action = '/schedule/' + id + '/set';
    }
    function closeReschedule() {
        document.getElementById('rescheduleModal').classList.add('hidden');
        document.getElementById('rescheduleModal').classList.remove('flex');
    }
    </script>
</body>
</html>