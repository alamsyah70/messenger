<?php

namespace App\Http\Controllers\Chat;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $users = User::query()
            ->with('branch')
            ->where('id', '!=', $user->id)
            ->orderBy('name')
            ->limit(100)
            ->get();

        return view('chat.index', compact('user', 'users'));
    }
}
