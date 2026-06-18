<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>History - Mentora</title>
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

            {{-- History — Active --}}
            <a href="/history" class="flex items-center gap-3 bg-white text-blue-600 px-4 py-3 rounded-xl font-semibold">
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

        {{-- Header --}}
        <div class="flex items-start justify-between mb-8">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">History</h1>
                <p class="text-gray-500 text-sm mt-1">Lihat kembali sesi mentoring Anda sebelumnya.</p>
            </div>
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-3 gap-4 mb-6">
            <div class="bg-white rounded-2xl p-6 flex justify-between items-center shadow-sm">
                <div>
                    <p class="text-gray-500 text-sm">Total Sessions</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $totalSessions }}</p>
                </div>
                <svg class="w-8 h-8" style="color:#6383FA" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                </svg>
            </div>
            <div class="bg-white rounded-2xl p-6 flex justify-between items-center shadow-sm">
                <div>
                    <p class="text-gray-500 text-sm">Hours Learned</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $hoursLearned }}j</p>
                </div>
                <svg class="w-8 h-8" style="color:#9B59B6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                </svg>
            </div>
            <div class="bg-white rounded-2xl p-6 flex justify-between items-center shadow-sm">
                <div>
                    <p class="text-gray-500 text-sm">Active Mentor</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $activeMentors }}</p>
                </div>
                <svg class="w-8 h-8" style="color:#27AE60" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/>
                </svg>
            </div>
        </div>

        {{-- Session List --}}
        @if($sessions->isEmpty())
            <div class="bg-white rounded-2xl p-16 text-center shadow-sm">
                <svg class="w-16 h-16 text-gray-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <p class="text-gray-400 font-medium">Belum ada riwayat sesi</p>
            </div>
        @else
            <div class="flex flex-col gap-4">
                @foreach($sessions as $session)
                <div class="bg-white rounded-2xl p-6 shadow-sm">
                    <div class="flex items-start justify-between mb-3">
                        <div class="flex items-center gap-4">
                            @if($session->mentor->photo ?? null)
                                <img src="{{ asset('storage/'.$session->mentor->photo) }}" class="w-12 h-12 rounded-full object-cover">
                            @else
                                <div class="w-12 h-12 rounded-full flex items-center justify-center text-white font-bold" style="background:#6383FA;">
                                    {{ strtoupper(substr($session->mentor->name ?? 'M', 0, 1)) }}
                                </div>
                            @endif
                            <div>
                                <p class="font-bold text-gray-800">{{ $session->title ?? 'Sesi Mentoring' }}</p>
                                <p class="text-xs text-gray-400 mt-0.5">with {{ $session->mentor->name ?? 'Mentor' }}</p>
                                <div class="flex items-center gap-1 mt-1">
                                    <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <p class="text-xs text-gray-400">{{ $session->duration ?? 0 }} hours</p>
                                </div>
                            </div>
                        </div>
                        <div class="text-right flex flex-col items-end gap-2">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold text-white" style="background:#6383FA;">
                                {{ $session->package ?? 'Paket Kompetisi' }}
                            </span>
                            <p class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($session->scheduled_at)->format('M d, Y') }}</p>
                        </div>
                    </div>
                    @if($session->notes ?? null)
                    <p class="text-sm text-gray-500 mb-4 leading-relaxed">{{ $session->notes }}</p>
                    @endif
                    <div class="flex gap-3">
                        @php
                            $existingReview = $userReviews[$session->mentor_id] ?? null;
                        @endphp
                        @if($existingReview)
                            <button onclick="openReviewModal({{ $session->mentor_id }}, '{{ addslashes($session->mentor->name ?? 'Mentor') }}', {{ $session->id }}, {{ $existingReview->rating }}, '{{ addslashes($existingReview->comment ?? '') }}', true)"
                                class="px-5 py-2 rounded-xl text-sm font-semibold border-2 hover:bg-gray-50 transition" style="color:#6383FA; border-color:#6383FA;">
                                Edit Review
                            </button>
                        @else
                            <button onclick="openReviewModal({{ $session->mentor_id }}, '{{ addslashes($session->mentor->name ?? 'Mentor') }}', {{ $session->id }}, 0, '', false)"
                                class="px-5 py-2 rounded-xl text-white text-sm font-semibold hover:opacity-90 transition" style="background:#6383FA;">
                                Review
                            </button>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>
    {{-- Success message --}}
    @if(session('success'))
        <div class="fixed top-6 right-6 bg-green-100 text-green-700 px-5 py-3 rounded-xl shadow-lg text-sm font-medium z-50">
            {{ session('success') }}
        </div>
    @endif

    {{-- Modal Review --}}
    <div id="reviewModal" class="hidden fixed inset-0 z-50 flex items-center justify-center" style="background:rgba(0,0,0,0.5);">
        <div class="bg-white rounded-2xl p-8 w-full max-w-md mx-4">
            <h3 id="reviewModalTitle" class="text-lg font-bold text-gray-800 mb-1">Beri Review</h3>
            <p id="reviewMentorName" class="text-gray-400 text-sm mb-6"></p>

            <form id="reviewForm" method="POST">
                @csrf
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-3">Rating</label>
                    <div class="flex gap-2" id="starContainer">
                        @for($i = 1; $i <= 5; $i++)
                        <svg onclick="setRating({{ $i }})" data-star="{{ $i }}"
                            class="w-9 h-9 cursor-pointer text-gray-200 transition"
                            fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.957a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.37 2.448a1 1 0 00-.364 1.118l1.287 3.957c.3.921-.755 1.688-1.54 1.118l-3.37-2.448a1 1 0 00-1.175 0l-3.37 2.448c-.784.57-1.838-.197-1.54-1.118l1.287-3.957a1 1 0 00-.364-1.118L2.063 9.384c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.95-.69l1.286-3.957z"/>
                        </svg>
                        @endfor
                    </div>
                    <input type="hidden" name="rating" id="ratingInput" required>
                    <input type="hidden" name="session_id" id="sessionIdInput">
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Komentar (opsional)</label>
                    <textarea name="comment" rows="3" placeholder="Ceritakan pengalaman mentoring kamu..."
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-blue-400"></textarea>
                </div>

                <div class="flex gap-3">
                    <button type="button" onclick="closeReviewModal()"
                        class="flex-1 py-3 rounded-xl border border-gray-200 text-sm font-semibold text-gray-500 hover:bg-gray-50">
                        Batal
                    </button>
                    <button type="submit" id="reviewSubmitBtn"
                        class="flex-1 py-3 rounded-xl text-white text-sm font-semibold hover:opacity-90 transition"
                        style="background:#6383FA;">
                        Kirim Review
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
    let selectedRating = 0;

    function openReviewModal(mentorId, mentorName, sessionId, existingRating, existingComment, isEdit) {
        document.getElementById('reviewModal').classList.remove('hidden');
        document.getElementById('reviewModal').classList.add('flex');
        document.getElementById('reviewMentorName').textContent = 'untuk ' + mentorName;
        document.getElementById('sessionIdInput').value = sessionId;
        document.getElementById('reviewForm').dataset.method = isEdit ? 'PUT' : 'POST';

        // Set action URL (selalu sama, method dibedakan via hidden _method)
        document.getElementById('reviewForm').action = '/mentor/' + mentorId + '/review';

        // Set atau hapus _method field untuk PUT
        let methodField = document.getElementById('methodField');
        if (methodField) methodField.remove();
        if (isEdit) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = '_method';
            input.id = 'methodField';
            input.value = 'PUT';
            document.getElementById('reviewForm').appendChild(input);
        }

        document.getElementById('reviewModalTitle').textContent = isEdit ? 'Edit Review' : 'Beri Review';
        document.getElementById('reviewSubmitBtn').textContent = isEdit ? 'Update Review' : 'Kirim Review';
        document.querySelector('#reviewForm textarea[name=comment]').value = existingComment || '';

        setRating(existingRating || 0);
    }

    function closeReviewModal() {
        document.getElementById('reviewModal').classList.add('hidden');
        document.getElementById('reviewModal').classList.remove('flex');
    }

    function setRating(rating) {
        selectedRating = rating;
        document.getElementById('ratingInput').value = rating;
        document.querySelectorAll('#starContainer svg').forEach(star => {
            const starValue = parseInt(star.dataset.star);
            star.classList.toggle('text-yellow-400', starValue <= rating);
            star.classList.toggle('text-gray-200', starValue > rating);
        });
    }

    setTimeout(() => {
        const successMsg = document.querySelector('.fixed.top-6.right-6');
        if (successMsg) {
            setTimeout(() => successMsg.style.display = 'none', 3000);
        }
    }, 100);
    </script>
</body>
</html>