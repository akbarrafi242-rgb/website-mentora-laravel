<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Mentora</title>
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
            <a href="/dashboard" class="flex items-center gap-3 bg-white text-blue-600 px-4 py-3 rounded-xl font-semibold">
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

            {{-- My Mentor --}}
            <a href="/my-mentor" class="flex items-center gap-3 text-white px-4 py-3 rounded-xl hover:bg-blue-500">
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

    {{-- Main Content --}}
    <div class="ml-56 flex-1 p-8">

        {{-- Top Bar --}}
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Selamat datang kembali, {{ Auth::user()->username }}</h1>
                <p class="text-gray-500 text-sm">Lanjutkan sesi mentor Anda</p>
            </div>
            <a href="/profile/edit">
                @if(Auth::user()->photo)
                    <img src="{{ asset('storage/'.Auth::user()->photo) }}" class="w-12 h-12 rounded-full object-cover cursor-pointer">
                @else
                    <div class="w-12 h-12 rounded-full flex items-center justify-center text-white font-bold text-lg cursor-pointer" style="background-color: #6383FA;">
                        {{ strtoupper(substr(Auth::user()->username, 0, 1)) }}
                    </div>
                @endif
            </a>
        </div>

        
        <div class="rounded-2xl mb-6" style="
            height: 300px;
            background-image: url('{{ asset('banner.jpg') }}');
            background-size: cover;
            background-position: 0% 30%;
        ">
        </div>

        {{-- Stats Cards --}}
        <div class="grid grid-cols-3 gap-4 mb-6">

            {{-- Active Sessions --}}
            <div class="bg-white rounded-2xl p-6 flex justify-between items-center shadow-sm">
                <div>
                    <p class="text-gray-500 text-sm">Active Sessions</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $activeSessions }}</p>
                </div>
                <svg class="w-8 h-8" style="color:#6383FA" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                    <line x1="16" y1="2" x2="16" y2="6"/>
                    <line x1="8" y1="2" x2="8" y2="6"/>
                    <line x1="3" y1="10" x2="21" y2="10"/>
                </svg>
            </div>

            {{-- Hours Learned --}}
            <div class="bg-white rounded-2xl p-6 flex justify-between items-center shadow-sm">
                <div>
                    <p class="text-gray-500 text-sm">Hours Learned</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $hoursLearned }}</p>                </div>
                <svg class="w-8 h-8" style="color:#9B59B6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10"/>
                    <polyline points="12 6 12 12 16 14"/>
                </svg>
            </div>

            {{-- Progress --}}
            <div class="bg-white rounded-2xl p-6 flex justify-between items-center shadow-sm">
                <div>
                    <p class="text-gray-500 text-sm">Progress</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $overallProgress }}%</p>
                </div>
                <svg class="w-8 h-8" style="color:#27AE60" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <line x1="18" y1="20" x2="18" y2="10"/>
                    <line x1="12" y1="20" x2="12" y2="4"/>
                    <line x1="6" y1="20" x2="6" y2="14"/>
                </svg>
            </div>

        </div>

        {{-- Popular Mentors --}}
        <div class="mb-6">
            <h2 class="text-xl font-bold text-gray-800 text-center mb-4">Our Popular Mentor</h2>

            {{-- Category Buttons --}}
            <div class="flex gap-3 mb-4" id="categoryButtons">
                <button onclick="filterMentor('all')" class="category-btn active-btn text-white px-5 py-2 rounded-full font-semibold text-sm" style="background-color: #6383FA;">Semua</button>
                <button onclick="filterMentor('Business & Innovation')" class="category-btn bg-white text-gray-600 px-5 py-2 rounded-full border text-sm hover:bg-gray-50">Business & Innovation</button>
                <button onclick="filterMentor('UI/UX Design')" class="category-btn bg-white text-gray-600 px-5 py-2 rounded-full border text-sm hover:bg-gray-50">UI/UX Design</button>
                <button onclick="filterMentor('Data & AI')" class="category-btn bg-white text-gray-600 px-5 py-2 rounded-full border text-sm hover:bg-gray-50">Data & AI</button>
                <button onclick="filterMentor('Web Development')" class="category-btn bg-white text-gray-600 px-5 py-2 rounded-full border text-sm hover:bg-gray-50">Web Development</button>
                <button onclick="filterMentor('Security & Network')" class="category-btn bg-white text-gray-600 px-5 py-2 rounded-full border text-sm hover:bg-gray-50">Security & Network</button>
            </div>

            {{-- Mentor Cards --}}
            <div class="grid grid-cols-4 gap-4" id="mentorGrid">
                @forelse($mentors as $mentor)
                <div class="bg-white rounded-2xl shadow-sm overflow-hidden mentor-card" data-category="{{ $mentor->category }}">
                    <div class="h-44 overflow-hidden">
                        @if($mentor->photo)
                            <img src="{{ asset('storage/' . $mentor->photo) }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-gray-200 flex items-center justify-center">
                                <span class="text-gray-400">No Photo</span>
                            </div>
                        @endif
                    </div>
                    <div class="p-4">
                        <div class="flex items-center gap-1 mb-1">
                            <svg class="w-3.5 h-3.5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.957a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.37 2.448a1 1 0 00-.364 1.118l1.287 3.957c.3.921-.755 1.688-1.54 1.118l-3.37-2.448a1 1 0 00-1.175 0l-3.37 2.448c-.784.57-1.838-.197-1.54-1.118l1.287-3.957a1 1 0 00-.364-1.118L2.063 9.384c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.95-.69l1.286-3.957z"/>
                            </svg>
                            <span class="text-xs font-bold text-gray-700">{{ number_format($mentor->reviews_avg_rating, 1) }}</span>
                            <span class="text-xs text-gray-400">({{ $mentor->reviews_count }} Ulasan)</span>
                        </div>
                        <p class="text-gray-500 text-sm">{{ $mentor->skill }}</p>
                        <p class="font-semibold text-gray-800">{{ $mentor->name }}</p>
                    </div>
                </div>
                @empty
                <div class="col-span-4 text-center text-gray-400 py-8">
                    Belum ada mentor tersedia
                </div>
                @endforelse
            </div>
        </div>

        {{-- Upcoming Sessions --}}
        <div>
            <h2 class="text-xl font-bold text-gray-800 mb-4">Upcoming Sessions</h2>
            <div class="flex flex-col gap-3">
                @forelse($upcomingSessions as $session)
                <div class="bg-white rounded-2xl p-5 shadow-sm flex justify-between items-center">
                    <div>
                        <p class="font-bold text-gray-800">{{ $session->title }}</p>
                        <p class="text-gray-500 text-sm">{{ $session->description }}</p>
                    </div>
                    <p class="font-semibold text-gray-700 text-sm">
                        {{ \Carbon\Carbon::parse($session->scheduled_at)->format('l, H.i A') }}
                    </p>
                </div>
                @empty
                <div class="bg-white rounded-2xl p-5 shadow-sm text-center text-gray-400">
                    Belum ada sesi mendatang
                </div>
                @endforelse
            </div>
        </div>

    </div>

    {{-- Script Filter --}}
    <script>
    function filterMentor(category) {
        document.querySelectorAll('.category-btn').forEach(btn => {
            btn.style.backgroundColor = '';
            btn.style.color = '';
            btn.classList.remove('text-white');
            btn.classList.add('bg-white', 'text-gray-600');
        });

        event.target.style.backgroundColor = '#6383FA';
        event.target.style.color = 'white';
        event.target.classList.remove('bg-white', 'text-gray-600');

        document.querySelectorAll('.mentor-card').forEach(card => {
            if (category === 'all' || card.dataset.category === category) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    }
    </script>

</body>
</html>