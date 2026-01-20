<?php

namespace App\Http\Controllers;

use App\Models\Group;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $groups = $user->groups;
        $friends = $user->friends();
        
        // Redirect to the first group if it exists, otherwise show a generic page
        if ($groups->isNotEmpty()) {
            return redirect()->route('chat.group', $groups->first());
        }

        return view('chat.index', compact('groups', 'friends'));
    }

    public function showGroup(Group $group)
    {
        $user = Auth::user();
        // Ensure the user is a member of the group
        if (!$user->groups->contains($group)) {
            abort(403);
        }

        $groups = $user->groups;
        $friends = $user->friends();
        $messages = $group->messages()->with('user:id,username,avatar')->orderBy('created_at', 'asc')->take(50)->get();

        return view('chat.group', compact('group', 'groups', 'friends', 'messages'));
    }
}