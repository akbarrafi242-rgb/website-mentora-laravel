<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat - Mentora</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; }
        #chat-box { scroll-behavior: smooth; }
    </style>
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
    <div class="ml-56 flex-1 flex flex-col" style="height:100vh;">

        {{-- Chat Container --}}
        <div class="flex-1 mx-8 my-6 bg-white rounded-2xl shadow-sm flex flex-col overflow-hidden">

            {{-- Chat Header --}}
            <div class="flex items-center gap-4 px-6 py-4 border-b border-gray-100">
                <a href="/mentor/participants" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </a>
                @if($booking->user && $booking->user->photo)
                    <img src="{{ asset('storage/'.$booking->user->photo) }}" class="w-10 h-10 rounded-full object-cover">
                @else
                    <div class="w-10 h-10 rounded-full flex items-center justify-center text-white font-bold flex-shrink-0" style="background:#6383FA;">
                        {{ strtoupper(substr($booking->user->username ?? 'U', 0, 1)) }}
                    </div>
                @endif
                <div class="flex-1">
                    <p class="font-bold text-gray-800">{{ $booking->user->username ?? 'User' }}</p>
                    <p class="text-gray-400 text-xs">{{ $booking->package ?? $booking->title }}</p>
                </div>
            </div>

            {{-- Messages --}}
            <div id="chat-box" class="flex-1 overflow-y-auto px-6 py-4 flex flex-col gap-4">
                @if($messages->isEmpty())
                    <div class="flex-1 flex items-center justify-center text-gray-400 text-sm">
                        Belum ada pesan. Mulai percakapan!
                    </div>
                @else
                    @foreach($messages as $msg)
                    @php $isMine = $msg->sender_id === auth()->id(); @endphp
                    <div class="flex {{ $isMine ? 'justify-end' : 'justify-start' }}">
                        <div class="max-w-sm">
                            <div class="px-4 py-3 rounded-2xl text-sm {{ $isMine ? 'text-white' : 'text-gray-800 bg-gray-100' }}"
                                style="{{ $isMine ? 'background:#6383FA;' : '' }}">
                                {{ $msg->body }}
                            </div>
                            <p class="text-xs text-gray-400 mt-1 {{ $isMine ? 'text-right' : '' }}">
                                {{ \Carbon\Carbon::parse($msg->created_at)->format('h:i A') }}
                            </p>
                        </div>
                    </div>
                    @endforeach
                @endif
            </div>

            {{-- Input --}}
            <div class="px-6 py-4 border-t border-gray-100">
                <form method="POST" action="/mentor/participants/{{ $booking->id }}/chat" class="flex items-center gap-3">
                    @csrf
                    <button type="button" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                    </button>
                    <button type="button" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </button>
                    <input type="text" name="body" required placeholder="Type a message..."
                        class="flex-1 bg-gray-100 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 text-gray-700"
                        style="--tw-ring-color:#6383FA;">
                    <button type="submit"
                        class="w-10 h-10 rounded-xl flex items-center justify-center text-white flex-shrink-0 hover:opacity-90 transition"
                        style="background:#6383FA;">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </div>

<script>
    // Auto scroll to bottom
    const chatBox = document.getElementById('chat-box');
    chatBox.scrollTop = chatBox.scrollHeight;
</script>
</body>
</html>