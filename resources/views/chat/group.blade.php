@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex h-screen">
        <!-- Sidebar Kiri: Grup & Teman -->
        <div class="w-1/4 bg-gray-100 p-4 overflow-y-auto">
            <h3 class="font-bold mb-4">💬 Grup Anda</h3>
            <div class="space-y-2 mb-6">
                @foreach($groups as $g)
                <a href="{{ route('chat.group', $g->id) }}" 
                   class="block p-3 rounded {{ $g->id === $group->id ? 'bg-blue-100' : 'bg-white' }} hover:bg-blue-50">
                    <div class="font-medium">{{ $g->name }}</div>
                </a>
                @endforeach
                <button @click="showCreateGroupModal = true" class="w-full p-3 bg-blue-500 text-white rounded hover:bg-blue-600">
                    + Buat Grup Baru
                </button>
            </div>
            
            <h3 class="font-bold mb-4">👥 Teman</h3>
            <div class="space-y-2">
                @foreach($friends as $friend)
                <div class="flex items-center p-2 bg-white rounded">
                    <img src="{{ asset('storage/' . $friend->avatar) }}" 
                         class="w-8 h-8 rounded-full mr-2">
                    <a href="{{ route('profile.show', $friend) }}">{{ $friend->username }}</a>
                    <span class="ml-auto w-2 h-2 bg-green-500 rounded-full"></span>
                </div>
                @endforeach
            </div>
        </div>
        
        <!-- Area Chat Utama -->
        <div class="w-3/4 flex flex-col">
            <!-- Header Grup -->
            <div class="p-4 border-b bg-white">
                <h2 class="text-xl font-bold">{{ $group->name }}</h2>
                <p class="text-gray-600">Anggota online: <span id="online-users-count">0</span></p>
            </div>
            
            <!-- Area Pesan -->
            <div class="flex-1 p-4 overflow-y-auto bg-gray-50" id="messages">
                @foreach($messages as $message)
                <div class="mb-4">
                    <div class="flex items-start">
                        <img src="{{ asset('storage/' . $message->user->avatar) }}" 
                             class="w-8 h-8 rounded-full mr-2">
                        <div>
                            <div class="font-bold">{{ $message->user->username }}</div>
                            <div class="bg-white p-3 rounded-lg max-w-xl">
                                {{ $message->message }}
                            </div>
                            <div class="text-xs text-gray-500 mt-1">
                                {{ $message->created_at->format('H:i') }}
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <!-- Input Pesan -->
            <div class="p-4 border-t bg-white">
                <form id="messageForm" class="flex">
                    <input type="text" 
                           id="messageInput"
                           placeholder="Ketik pesan..." 
                           class="flex-1 p-3 border rounded-l-lg focus:outline-none focus:border-blue-500">
                    <button type="submit" 
                            class="bg-blue-500 text-white p-3 rounded-r-lg hover:bg-blue-600">
                        Kirim
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Create Group Modal -->
<div x-show="showCreateGroupModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
    <div class="bg-white p-8 rounded-lg">
        <h2 class="text-2xl font-bold mb-4">Buat Grup Baru</h2>
        <form action="{{ route('groups.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label for="name" class="block text-gray-700">Nama Grup</label>
                <input type="text" name="name" id="name" class="w-full border rounded p-2" required>
            </div>
            <div class="mb-4">
                <label for="description" class="block text-gray-700">Deskripsi</label>
                <textarea name="description" id="description" rows="3" class="w-full border rounded p-2"></textarea>
            </div>
            <div class="flex justify-end">
                <button type="button" @click="showCreateGroupModal = false" class="mr-2 bg-gray-300 p-2 rounded">Batal</button>
                <button type="submit" class="bg-blue-500 text-white p-2 rounded">Buat</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('chat', () => ({
            showCreateGroupModal: false,
        }))
    });

    let lastMessageId = {{ $messages->last()->id ?? 0 }};

    function fetchMessages() {
        fetch(`/api/chat/{{ $group->id }}/messages?last_id=${lastMessageId}`)
            .then(response => response.json())
            .then(data => {
                if(data.messages.length > 0) {
                    lastMessageId = data.last_id;
                    data.messages.forEach(message => {
                        appendMessage(message);
                    });
                    scrollToBottom();
                }
            });
    }

    function fetchOnlineUsers() {
        fetch(`/api/chat/{{ $group->id }}/online`)
            .then(response => response.json())
            .then(users => {
                document.getElementById('online-users-count').innerText = users.length;
            });
    }

    function appendMessage(message) {
        const messagesEl = document.getElementById('messages');
        const messageEl = document.createElement('div');
        messageEl.className = 'mb-4';
        messageEl.innerHTML = `
            <div class="flex items-start">
                <img src="/storage/${message.user.avatar}" class="w-8 h-8 rounded-full mr-2">
                <div>
                    <div class="font-bold">${message.user.username}</div>
                    <div class="bg-white p-3 rounded-lg max-w-xl">${message.message}</div>
                    <div class="text-xs text-gray-500 mt-1">${new Date(message.created_at).toLocaleTimeString()}</div>
                </div>
            </div>`;
        messagesEl.appendChild(messageEl);
    }

    function scrollToBottom() {
        const messagesEl = document.getElementById('messages');
        messagesEl.scrollTop = messagesEl.scrollHeight;
    }

    document.getElementById('messageForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        let messageInput = document.getElementById('messageInput');
        let message = messageInput.value;
        
        fetch('/api/chat/{{ $group->id }}/send', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            },
            body: JSON.stringify({message: message})
        })
        .then(response => response.json())
        .then(sentMessage => {
             // We can optionally append the message directly for faster UI response
             // But polling will pick it up anyway.
        });
        
        messageInput.value = '';
    });

    setInterval(fetchMessages, 3000);
    setInterval(fetchOnlineUsers, 10000);
    
    scrollToBottom();
    fetchOnlineUsers();
</script>
@endsection
