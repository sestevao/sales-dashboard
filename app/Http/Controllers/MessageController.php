<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function index()
    {
        $messages = Message::with('sender')
            ->where('recipient_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return Inertia::render('Messages/Index', [
            'messages' => $messages,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'recipient_id' => 'required|exists:users,id',
            'subject' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        Message::create([
            'sender_id' => Auth::id(),
            'recipient_id' => $validated['recipient_id'],
            'subject' => $validated['subject'],
            'content' => $validated['content'],
            'is_read' => false,
        ]);

        return redirect()->back()->with('success', 'Message sent successfully.');
    }

    public function update(Request $request, Message $message)
    {
        // Mark as read
        if ($message->recipient_id === Auth::id()) {
            $message->update(['is_read' => true]);
        }
        
        return redirect()->back();
    }

    public function destroy(Message $message)
    {
        if ($message->recipient_id === Auth::id() || $message->sender_id === Auth::id()) {
            $message->delete();
        }

        return redirect()->back()->with('success', 'Message deleted.');
    }
}
