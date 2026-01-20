<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GroupController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
        ]);
        
        $group = Group::create([
            'name' => $request->name,
            'description' => $request->description,
            'owner_id' => Auth::id(),
        ]);
        
        $group->members()->attach(Auth::id());
        
        return redirect()->route('chat.group', $group->id)
            ->with('success', 'Grup berhasil dibuat!');
    }

    public function join(Group $group)
    {
        $group->members()->attach(Auth::id());
        return back()->with('success', 'Anda telah bergabung dengan grup ' . $group->name);
    }

    public function leave(Group $group)
    {
        $group->members()->detach(Auth::id());
        return redirect('/chat')->with('success', 'Anda telah meninggalkan grup ' . $group->name);
    }

    public function invite(Request $request, Group $group)
    {
        $request->validate(['user_id' => 'required|exists:users,id']);
        $user = User::find($request->user_id);

        if (!$group->members->contains($user->id)) {
            $group->members()->attach($user->id);
            return back()->with('success', $user->username . ' has been invited to the group.');
        }
        
        return back()->with('info', $user->username . ' is already in the group.');
    }
}