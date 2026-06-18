<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat - Mentora</title>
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
            <a href="/dashboard" class="flex items-center gap-3 text-white px-4 py-3 rounded-xl hover:bg-blue-500 text-sm">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M3 3h8v8H3zm0 10h8v8H3zm10-10h8v8h-8zm0 10h8v8h-8z"/></svg>
                Dashboard
            </a>
            <a href="/find-mentor" class="flex items-center gap-3 text-white px-4 py-3 rounded-xl hover:bg-blue-500 text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
                Find Mentor
            </a>
            <a href="/my-mentor" class="flex items-center gap-3 bg-white text-blue-600 px-4 py-3 rounded-xl font-semibold text-sm">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/></svg>
                My Mentor
            </a>
            <a href="/schedule" class="flex items-center gap-3 text-white px-4 py-3 rounded-xl hover:bg-blue-500 text-sm">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67V7z"/></svg>
                Schedule
            </a>
            <a href="/history" class="flex items-center gap-3 text-white px-4 py-3 rounded-xl hover:bg-blue-500 text-sm">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M13 3a9 9 0 0 0-9 9H1l3.89 3.89.07.14L9 12H6c0-3.87 3.13-7 7-7s7 3.13 7 7-3.13 7-7 7c-1.93 0-3.68-.79-4.94-2.06l-1.42 1.42A8.954 8.954 0 0 0 13 21a9 9 0 0 0 0-18zm-1 5v5l4.28 2.54.72-1.21-3.5-2.08V8H12z"/></svg>
                History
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
                <a href="/my-mentor" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </a>
                @if($booking->mentor && $booking->mentor->photo)
                    <img src="{{ asset('storage/'.$booking->mentor->photo) }}" class="w-10 h-10 rounded-full object-cover">
                @else
                    <div class="w-10 h-10 rounded-full flex items-center justify-center text-white font-bold flex-shrink-0" style="background:#6383FA;">
                        {{ strtoupper(substr($booking->mentor->name ?? 'M', 0, 1)) }}
                    </div>
                @endif
                <div class="flex-1">
                    <p class="font-bold text-gray-800">{{ $booking->mentor->name ?? 'Mentor' }}</p>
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
                                @if($msg->body)
                                    {{ $msg->body }}
                                @endif
                                @if($msg->attachment)
                                    <a href="{{ asset('storage/'.$msg->attachment) }}" target="_blank" class="flex items-center gap-2 mt-1 underline {{ $isMine ? 'text-white' : 'text-blue-600' }}">
                                        📎 Lihat Lampiran
                                    </a>
                                @endif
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
            <div class="px-6 py-4 border-t border-gray-100 relative">

                {{-- Preview file terpilih --}}
                <div id="filePreview" class="hidden mb-2 flex items-center gap-2 bg-blue-50 rounded-xl px-3 py-2 text-xs text-gray-600">
                    <svg class="w-4 h-4" style="color:#6383FA" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                    <span id="fileName" class="flex-1 truncate"></span>
                    <button type="button" onclick="removeFile()" class="text-gray-400 hover:text-red-500">✕</button>
                </div>

                {{-- Emoji Picker --}}
                <div id="emojiPicker" class="hidden absolute bottom-20 left-6 bg-white border border-gray-200 rounded-xl shadow-lg p-3 grid grid-cols-6 gap-1 z-20">
                    @foreach(['😀','😂','😍','😎','👍','🙏','🎉','🔥','❤️','😢','😮','🤔','👏','💡','✅','🚀','📌','⭐'] as $emoji)
                    <button type="button" onclick="insertEmoji('{{ $emoji }}')" class="text-xl hover:bg-gray-100 rounded p-1">{{ $emoji }}</button>
                    @endforeach
                </div>

                <form id="chatForm" method="POST" action="/user/chat/{{ $booking->id }}" enctype="multipart/form-data" class="flex items-center gap-3">
                    @csrf

                    {{-- File Upload --}}
                    <input type="file" id="fileInput" name="attachment" class="hidden" onchange="handleFileSelect(this)">
                    <button type="button" onclick="document.getElementById('fileInput').click()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                    </button>

                    {{-- Emoji --}}
                    <button type="button" onclick="toggleEmojiPicker()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </button>

                    <input type="text" name="body" id="messageInput" placeholder="Type a message..."
                        class="flex-1 bg-gray-100 rounded-xl px-4 py-3 text-sm focus:outline-none text-gray-700">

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
        const chatBox = document.getElementById('chat-box');
        chatBox.scrollTop = chatBox.scrollHeight;

        function toggleEmojiPicker() {
            document.getElementById('emojiPicker').classList.toggle('hidden');
        }

        function insertEmoji(emoji) {
            const input = document.getElementById('messageInput');
            input.value += emoji;
            input.focus();
            document.getElementById('emojiPicker').classList.add('hidden');
        }

        function handleFileSelect(input) {
            if (input.files && input.files[0]) {
                document.getElementById('fileName').textContent = input.files[0].name;
                document.getElementById('filePreview').classList.remove('hidden');
            }
        }

        function removeFile() {
            document.getElementById('fileInput').value = '';
            document.getElementById('filePreview').classList.add('hidden');
        }

        document.addEventListener('click', function(e) {
            const picker = document.getElementById('emojiPicker');
            const isEmojiButton = e.target.closest('button[onclick="toggleEmojiPicker()"]');
            if (!picker.contains(e.target) && !isEmojiButton) {
                picker.classList.add('hidden');
            }
        });
    </script>
</body>
</html>