@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-md p-8">
        <div class="flex items-center mb-6">
            <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->username }}" class="w-24 h-24 rounded-full mr-6">
            <div>
                <h1 class="text-3xl font-bold">{{ $user->username }}</h1>
                <p class="text-gray-600">{{ $user->email }}</p>
            </div>
        </div>

        <div class="border-t pt-6">
            <h2 class="text-xl font-semibold mb-4">Groups</h2>
            @if($user->groups->count() > 0)
                <ul class="space-y-2">
                    @foreach($user->groups as $group)
                        <li class="p-4 bg-gray-50 rounded-md">
                            <a href="{{ route('chat.group', $group) }}" class="font-bold text-blue-600 hover:underline">{{ $group->name }}</a>
                        </li>
                    @endforeach
                </ul>
            @else
                <p>{{ $user->username }} is not a member of any groups yet.</p>
            @endif
        </div>
        
        @if(auth()->id() !== $user->id)
            <div class="border-t pt-6 mt-6">
                <h2 class="text-xl font-semibold mb-4">Friendship</h2>
                {{-- Add friend/unfriend button here --}}
            </div>
        @endif

    </div>
</div>
@endsection
