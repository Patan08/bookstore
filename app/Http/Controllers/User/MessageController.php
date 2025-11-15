<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function index()
{
    // ambil semua chat user ini (root message)
    $messages = Message::where('user_id', Auth::id())->whereNull('parent_id')->with('replies')->get();
    return view('user.messages.index', compact('messages'));
}

public function store(Request $request)
{
    $request->validate(['message' => 'required']);

    Message::create([
        'user_id' => Auth::id(),
        'message' => $request->message
    ]);

    return redirect()->back();
}

// public function reply(Request $request, Message $message)
// {
//     $request->validate(['message' => 'required']);

//     Message::create([
//         'user_id' => Auth::id(),
//         'message' => $request->message,
//         'parent_id' => $message->id
//     ]);

//     return redirect()->back();
// }

}

