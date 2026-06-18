<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reviews & Ratings - Mentora</title>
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
            <a href="/mentor/reviews" class="flex items-center gap-3 bg-white text-blue-600 px-4 py-3 rounded-xl font-semibold text-sm">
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

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Reviews & Ratings</h1>
            <p class="text-gray-400 text-sm mt-1">See what your participants are saying</p>
        </div>

        {{-- Stats Cards --}}
        <div class="grid grid-cols-3 gap-4 mb-8">
            {{-- Satisfaction Rate --}}
            <div class="rounded-2xl p-6 text-white" style="background:linear-gradient(135deg,#4CAF50,#2E7D32);">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <p class="text-3xl font-bold">{{ $satisfactionRate }}%</p>
                        <p class="text-green-100 text-sm mt-1">Satisfaction Rate</p>
                        <p class="text-green-200 text-xs mt-1">+2% from last month</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center bg-white bg-opacity-20">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                    </div>
                </div>
            </div>

            {{-- Average Rating --}}
            <div class="rounded-2xl p-6 text-white" style="background:linear-gradient(135deg,#FF9800,#E65100);">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <p class="text-3xl font-bold">{{ $averageRating }}</p>
                        <p class="text-orange-100 text-sm mt-1">Average Rating</p>
                        <p class="text-orange-200 text-xs mt-1">From {{ $totalReviews }} reviews</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center bg-white bg-opacity-20">
                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                    </div>
                </div>
            </div>

            {{-- Positive Reviews --}}
            <div class="rounded-2xl p-6 text-white" style="background:linear-gradient(135deg,#6383FA,#3F51B5);">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <p class="text-3xl font-bold">{{ $positiveReviews }}</p>
                        <p class="text-blue-100 text-sm mt-1">Positive Reviews</p>
                        <p class="text-blue-200 text-xs mt-1">{{ $positiveRate }}% positive</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center bg-white bg-opacity-20">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"/></svg>
                    </div>
                </div>
            </div>
        </div>

        {{-- Bottom 2 Columns --}}
        <div class="grid grid-cols-2 gap-6">

            {{-- Rating Distribution --}}
            <div class="bg-white rounded-2xl p-6 shadow-sm">
                <h2 class="font-bold text-gray-800 mb-5">Rating Distribution</h2>
                @php
                    $ratingCounts = [5=>0, 4=>0, 3=>0, 2=>0, 1=>0];
                    foreach($reviews as $r) {
                        if(isset($ratingCounts[$r->rating])) $ratingCounts[$r->rating]++;
                    }
                    $maxCount = max(array_values($ratingCounts)) ?: 1;
                @endphp
                <div class="flex flex-col gap-3">
                    @foreach([5,4,3,2,1] as $star)
                    @php
                        $count = $ratingCounts[$star];
                        $pct = $totalReviews > 0 ? round(($count / $totalReviews) * 100) : 0;
                    @endphp
                    <div class="flex items-center gap-3">
                        <span class="text-sm text-gray-600 w-4">{{ $star }}</span>
                        <div class="flex-1 bg-gray-100 rounded-full h-2">
                            <div class="h-2 rounded-full {{ $star >= 4 ? 'bg-yellow-400' : ($star == 3 ? 'bg-orange-400' : 'bg-red-400') }}"
                                style="width:{{ $pct }}%;"></div>
                        </div>
                        <span class="text-xs text-gray-400 w-8">{{ $count }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Recent Reviews --}}
            <div class="bg-white rounded-2xl p-6 shadow-sm">
                <h2 class="font-bold text-gray-800 mb-5">Recent Reviews</h2>
                @if($reviews->isEmpty())
                    <div class="flex items-center justify-center h-40 text-gray-400 text-sm">
                        Belum ada review
                    </div>
                @else
                    <div class="flex flex-col gap-4 overflow-y-auto" style="max-height:400px;">
                        @foreach($reviews as $review)
                        <div class="pb-4 border-b border-gray-100 last:border-0 last:pb-0">
                            <div class="flex items-start gap-3 mb-2">
                                @if($review->user && $review->user->photo)
                                    <img src="{{ asset('storage/'.$review->user->photo) }}" class="w-9 h-9 rounded-full object-cover flex-shrink-0">
                                @else
                                    <div class="w-9 h-9 rounded-full flex items-center justify-center text-white text-xs font-bold flex-shrink-0" style="background:#6383FA;">
                                        {{ strtoupper(substr($review->user->username ?? 'U', 0, 1)) }}
                                    </div>
                                @endif
                                <div class="flex-1">
                                    <div class="flex items-center justify-between">
                                        <p class="font-semibold text-gray-800 text-sm">{{ $review->user->username ?? 'User' }}</p>
                                        <p class="text-gray-400 text-xs">{{ \Carbon\Carbon::parse($review->created_at)->format('M d, Y') }}</p>
                                    </div>
                                    <p class="text-gray-400 text-xs mt-0.5">{{ $review->package ?? 'Mentoring Session' }}</p>
                                    {{-- Stars --}}
                                    <div class="flex gap-0.5 mt-1">
                                        @for($i = 1; $i <= 5; $i++)
                                            <svg class="w-3.5 h-3.5 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                                        @endfor
                                    </div>
                                </div>
                            </div>
                            @if($review->comment)
                            <p class="text-gray-500 text-xs ml-12 leading-relaxed">{{ $review->comment }}</p>
                            @endif
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</body>
</html>