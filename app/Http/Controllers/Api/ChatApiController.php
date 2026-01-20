<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatApiController extends Controller
{
    public function getMessages(Group $group, Request $request)
    {
        $lastMessageId = $request->get('last_id', 0);

        $messages = $group->messages()
            ->where('id', '>', $lastMessageId)
            ->with('user:id,username,avatar')
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json([
            'messages' => $messages,
            'last_id' => $messages->last() ? $messages->last()->id : $lastMessageId
        ]);
    }

    public function sendMessage(Request $request, Group $group)
    {
        $request->validate([
            'message' => 'required|string|max:500'
        ]);

        $message = Message::create([
            'group_id' => $group->id,
            'user_id' => Auth::id(),
            'message' => $request->message
        ]);

        $message->load('user:id,username,avatar');

        return response()->json($message);
    }

    public function getOnlineUsers(Group $group)
    {
        $users = $group->members()
            ->where('last_seen', '>', now()->subMinutes(5))
            ->select('id', 'username', 'avatar')
            ->get();
            
        return response()->json($users);
    }
}