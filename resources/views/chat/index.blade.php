@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8 text-center">
    <h1 class="text-4xl font-bold mb-4">Selamat Datang di Komunitas Chat!</h1>
    <p class="text-xl text-gray-600 mb-8">Sepertinya Anda belum bergabung dengan grup manapun.</p>
    
    <button @click="showCreateGroupModal = true" class="bg-blue-500 text-white font-bold py-2 px-4 rounded hover:bg-blue-600">
        Buat Grup Baru
    </button>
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
</script>
@endsection
