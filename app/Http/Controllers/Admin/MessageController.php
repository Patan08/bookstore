<?php 
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    // Daftar semua user yang pernah chat
    public function index()
    {
        // Ambil list user dengan chat terakhir dan jumlah unread
        $users = User::whereHas('messages', function ($q) {
            $q->whereNull('parent_id');
        })->with(['messages' => function($q) {
            $q->latest()->first();
        }])->get();

        return view('admin.messages.index', compact('users'));
    }

    // Thread chat dengan user tertentu
    public function showUserThread($userId)
    {
        $user = User::findOrFail($userId);

        // Ambil root message + replies
        $messages = Message::where('user_id', $userId)
            ->whereNull('parent_id')
            ->with('replies')
            ->get();

        return view('admin.messages.thread', compact('user', 'messages'));
    }

    // Balas pesan
    public function reply(Request $request, $messageId)
    {
        $request->validate(['message' => 'required']);

        $parentMessage = Message::findOrFail($messageId);

        Message::create([
            'admin_id' => Auth::id(),
            'user_id' => $parentMessage->user_id,
            'message' => $request->message,
            'parent_id' => $parentMessage->id,
        ]);

        return redirect()->back();
    }
}
