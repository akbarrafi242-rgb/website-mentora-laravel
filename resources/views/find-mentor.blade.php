<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find Mentor - Mentora</title>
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

            {{-- ACTIVE --}}
            <a href="/find-mentor" class="flex items-center gap-3 bg-white text-blue-600 px-4 py-3 rounded-xl font-semibold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>
                </svg>
                Find Mentor
            </a>

            <a href="/my-mentor" class="flex items-center gap-3 text-white px-4 py-3 rounded-xl hover:bg-blue-500">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/></svg>
                My Mentor
            </a>

            <a href="/schedule" class="flex items-center gap-3 text-white px-4 py-3 rounded-xl hover:bg-blue-500">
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
            <button type="submit" class="w-full bg-red-500 text-white py-3 rounded-xl hover:bg-red-600 font-semibold">
                Log out
            </button>
        </form>
    </div>

    {{-- Main Content --}}
    <div class="ml-56 flex-1 p-8">

        {{-- Header --}}
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Find Mentor</h1>
            <p class="text-gray-500 text-sm mt-1">Jelajahi dan terhubung dengan mentor berpengalaman di bidang Anda.</p>
        </div>

        {{-- Search Bar --}}
        <form method="GET" action="/find-mentor" class="mb-6">
            <div class="flex items-center bg-white rounded-2xl px-5 py-3.5 shadow-sm border border-gray-200">
                <svg class="w-5 h-5 text-gray-400 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>
                </svg>
                <input type="text" name="search" value="{{ $search ?? '' }}"
                    placeholder="Search"
                    class="w-full focus:outline-none text-gray-700 bg-transparent text-sm">
            </div>
        </form>

        {{-- Category Filter --}}
        <div class="flex gap-3 mb-6 flex-wrap">
            @php
                $filterCategories = [
                    ''                      => 'Semua',
                    'Web Development'       => 'Web Development',
                    'UI/UX Design'          => 'UI/UX Design',
                    'Data & AI'             => 'Data & AI',
                    'Security & Network'    => 'Security & Network',
                    'Business & Innovation' => 'Business & Innovation',
                ];
            @endphp

            @foreach($filterCategories as $key => $label)
            <a href="/find-mentor?category={{ urlencode($key) }}&search={{ urlencode($search ?? '') }}"
                class="flex items-center gap-2 px-4 py-2 rounded-full text-sm font-medium border transition"
                style="{{ ($category ?? '') === $key ? 'background-color:#6383FA; color:white; border-color:#6383FA;' : 'background-color:white; color:#4B5563; border-color:#E5E7EB;' }}">
                {{ $label }}
            </a>
            @endforeach
        </div>

        {{-- Mentor Cards Grid --}}
        @if($packages->isEmpty())
            <div class="bg-white rounded-2xl p-10 text-center shadow-sm">
                <p class="text-gray-400 font-medium">Tidak ada mentor ditemukan</p>
            </div>
        @else
            <div class="grid grid-cols-4 gap-4">
                @foreach($packages as $package)
                @php
                    $mentor = $package->mentor;
                    $tags = $mentor->tags ?? [];
                    $avgRating = $mentor->reviews->avg('rating') ?? 0;
                @endphp

                <div class="bg-white rounded-2xl shadow-sm overflow-hidden">

                    {{-- Banner Image --}}
                    <div class="relative h-28">
                        @if($mentor->banner)
                            <img src="{{ asset('storage/' . $mentor->banner) }}"
                                class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center"
                                style="background: linear-gradient(135deg, #6383FA, #4B6FE8);">
                                <svg class="w-10 h-10 text-white opacity-30" fill="currentColor" viewBox="0 0 24 24">                                    <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12z"/>
                                </svg>
                            </div>
                        @endif

                        {{-- Rating: dari review, tampilkan "New" jika belum ada --}}
                        <span class="absolute bottom-3 right-3 flex items-center gap-1 text-xs font-bold bg-white px-2 py-1 rounded-md shadow">
                            <svg class="w-3.5 h-3.5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.957a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.37 2.448a1 1 0 00-.364 1.118l1.287 3.957c.3.921-.755 1.688-1.54 1.118l-3.37-2.448a1 1 0 00-1.175 0l-3.37 2.448c-.784.57-1.838-.197-1.54-1.118l1.287-3.957a1 1 0 00-.364-1.118L2.063 9.384c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.95-.69l1.286-3.957z"/>
                            </svg>
                            {{ $avgRating > 0 ? $avgRating : 'New' }}
                        </span>
                    </div>

                    {{-- Card Content --}}
                    <div class="p-4">

                        {{-- Title --}}
                        <h3 class="font-bold text-gray-800 text-sm mb-2 leading-snug">
                            {{ $package->title }}
                        </h3>

                        {{-- Tags (kompetisi yang ditawarkan mentor) --}}
                        @if(!empty($tags))
                        <div class="flex flex-wrap gap-1.5 mb-3">
                            @foreach($tags as $tag)
                            <span class="text-xs px-2 py-0.5 rounded font-medium"
                                style="background-color: #EEF2FF; color: #6383FA;">
                                {{ $tag }}
                            </span>
                            @endforeach
                        </div>
                        @endif

                        {{-- Mentor Info --}}
                        <div class="flex items-center gap-2 mb-3">
                            <img ... class="w-6 h-6 rounded-full object-cover">
                            <span class="text-xs text-gray-500 font-medium">
                                {{ $mentor->name }} · {{ $mentor->skill }}
                            </span>
                        </div>

                        {{-- Price --}}
                        <div class="mb-3">
                            <span class="font-bold text-gray-800 text-sm">
                                Rp. {{ number_format($package->price, 0, ',', '.') }}
                            </span>
                        </div>
                        
                        <div class="flex gap-4 mb-3">
                            <div class="flex items-center gap-1 text-xs text-gray-400">
                                <svg class="w-3.5 h-3.5" style="color:#6383FA" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>{{ $package->total_sessions }} Sesi</span>
                            </div>
                            <div class="flex items-center gap-1 text-xs text-gray-400">
                                <svg class="w-3.5 h-3.5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span>{{ $package->duration_weeks }} Minggu</span>
                            </div>
                        </div>

                        <button onclick="openBookModal({{ $mentor->id }}, '{{ addslashes($mentor->name) }}', '{{ addslashes($package->title) }}', {{ $package->price }})"
                            class="w-full py-2 rounded-xl text-white text-sm font-semibold hover:opacity-90 transition"
                            style="background:#6383FA;">
                            Book Mentor
                        </button>

                    </div>
                </div>
                @endforeach
            </div>
        @endif

    </div>

<div id="bookModal" class="fixed inset-0 z-50 hidden items-center justify-center" style="background:rgba(0,0,0,0.5);">
    <div class="bg-white rounded-2xl w-full max-w-lg mx-4 overflow-hidden">
        
        {{-- Header --}}
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <button onclick="closeBookModal()" class="flex items-center gap-2 text-gray-500 text-sm hover:text-gray-700">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Kembali
            </button>
            {{-- Stepper --}}
            <div class="flex items-center gap-2 text-xs">
                <span class="flex items-center gap-1 text-green-500 font-semibold">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 14.5l-4.5-4.5 1.41-1.41L10 13.67l7.09-7.09 1.41 1.41L10 16.5z"/></svg>
                    Detail
                </span>
                <span class="text-gray-300">—</span>
                <span class="flex items-center gap-1 font-bold" style="color:#6383FA;">
                    <span class="w-5 h-5 rounded-full text-white text-xs flex items-center justify-center" style="background:#6383FA;">2</span>
                    Checkout
                </span>
                <span class="text-gray-300">—</span>
                <span class="text-gray-400">3 Selesai</span>
            </div>
            {{-- Avatar --}}
            <div id="modalUserAvatar" class="flex items-center gap-2">
                <span id="modalUserName" class="text-sm font-semibold text-gray-700"></span>
                <div class="w-8 h-8 rounded-full flex items-center justify-center text-white text-xs font-bold" style="background:#6383FA;">
                    {{ strtoupper(substr(auth()->user()->username, 0, 1)) }}
                </div>
            </div>
        </div>

        <div class="p-6 overflow-y-auto" style="max-height:70vh;">
            
            {{-- Ringkasan Pesanan --}}
            <div class="bg-white border border-gray-200 rounded-2xl p-5 mb-5 shadow-sm">
                <p class="font-bold text-gray-800 mb-3">Ringkasan pesanan</p>
                <p id="modalPackageTitle" class="font-bold text-gray-800 text-sm"></p>
                <p id="modalMentorInfo" class="text-gray-400 text-xs mt-0.5 mb-4"></p>
                <div class="flex flex-col gap-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Harga Kelas</span>
                        <span id="modalPrice" class="text-gray-700 font-medium"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Biaya Platform</span>
                        <span class="text-gray-700 font-medium">IDR 0</span>
                    </div>
                    <div class="border-t border-gray-100 pt-2 flex justify-between">
                        <span class="font-bold text-gray-800">Total Pembayaran</span>
                        <span id="modalTotal" class="font-bold" style="color:#6383FA;"></span>
                    </div>
                </div>
            </div>

            {{-- Form Data Diri --}}
            <form id="bookForm" method="POST">
                @csrf
                <div class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm">
                    <p class="font-bold text-gray-800 mb-4">Data diri</p>
                    <div class="flex flex-col gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama lengkap</label>
                            <input type="text" name="title" value="{{ auth()->user()->username }}" required
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-blue-400">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Email</label>
                            <input type="email" value="{{ auth()->user()->email }}" readonly
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-100 bg-gray-50 text-sm text-gray-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">No. WhatsApp</label>
                            <input type="text" name="phone" value="{{ auth()->user()->phone }}" placeholder="08XX-XXXX-XXXX"
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-blue-400">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Universitas / Institusi</label>
                            <input type="text" name="instansi" value="{{ auth()->user()->instansi }}" placeholder="Universitas kamu"
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-blue-400">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Pesan (opsional)</label>
                            <textarea name="message" rows="2" placeholder="Ceritakan kebutuhan kamu..."
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-blue-400 resize-none"></textarea>
                        </div>
                        <input type="hidden" name="package" id="modalPackageInput">
                    </div>
                </div>

                <button type="submit"
                    class="w-full mt-4 py-3 rounded-xl text-white text-sm font-bold hover:opacity-90 transition"
                    style="background:#6383FA;">
                    Kirim Permintaan
                </button>

            </form>
        </div>
    </div>
</div>

<script>
function openBookModal(mentorId, mentorName, packageTitle, packagePrice) {
    document.getElementById('bookModal').classList.remove('hidden');
    document.getElementById('bookModal').classList.add('flex');
    document.getElementById('modalUserName').textContent = '{{ auth()->user()->username }}';
    document.getElementById('modalPackageTitle').textContent = packageTitle || mentorName;
    document.getElementById('modalMentorInfo').textContent = 'Mentor: ' + mentorName;
    document.getElementById('modalPrice').textContent = 'Rp. ' + Number(packagePrice).toLocaleString('id-ID');
    document.getElementById('modalTotal').textContent = 'Rp. ' + Number(packagePrice).toLocaleString('id-ID');
    document.getElementById('modalPackageInput').value = packageTitle;
    document.getElementById('bookForm').action = '/mentor/' + mentorId + '/book';
}

function closeBookModal() {
    document.getElementById('bookModal').classList.add('hidden');
    document.getElementById('bookModal').classList.remove('flex');
}
</script>
    
</body>
</html>