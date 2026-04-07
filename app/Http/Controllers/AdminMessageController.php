<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;

class AdminMessageController extends Controller
{
    public function index()
    {
        $customers = User::where('role', 'customer')->get();
        $messages = Message::where('receiver_id', auth()->id())
            ->orWhere('sender_id', auth()->id())
            ->with(['sender', 'receiver'])
            ->latest()
            ->paginate(10);

        return view('admin.messages.index', compact('customers', 'messages'));
    }

    public function show(User $user)
    {
        $messages = Message::where(function($query) use ($user) {
            $query->where('sender_id', auth()->id())
                ->where('receiver_id', $user->id);
        })->orWhere(function($query) use ($user) {
            $query->where('sender_id', $user->id)
                ->where('receiver_id', auth()->id());
        })
        ->with(['sender', 'receiver'])
        ->latest()
        ->get();

        // Mark messages as read
        Message::where('sender_id', $user->id)
            ->where('receiver_id', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return view('admin.messages.show', compact('user', 'messages'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'content' => 'required|string',
            'receiver_id' => 'required|exists:users,id'
        ]);

        try {
            Message::create([
                'sender_id' => auth()->id(),
                'receiver_id' => $validated['receiver_id'],
                'subject' => $validated['subject'],
                'content' => $validated['content'],
                'is_admin_reply' => true,
            ]);

            return back()->with('success', 'Message sent successfully!');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->withErrors(['error' => 'Failed to send message. Please try again.']);
        }
    }

    public function send(Request $request, User $user)
    {
        $request->validate([
            'content' => 'required|string|max:1000'
        ]);

        $message = Message::create([
            'sender_id' => auth()->id(),
            'receiver_id' => $user->id,
            'content' => $request->content,
            'is_admin_reply' => true
        ]);

        return redirect()->back()->with('success', 'Message sent successfully.');
    }

    public function markAsRead(Message $message)
    {
        if ($message->receiver_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $message->update(['is_read' => true]);
        return redirect()->back()->with('success', 'Message marked as read.');
    }

    public function reply(Request $request)
    {
        $request->validate([
            'message_id' => 'required|exists:messages,id',
            'content' => 'required|string|max:1000'
        ]);

        $originalMessage = Message::findOrFail($request->message_id);

        $message = Message::create([
            'sender_id' => auth()->id(),
            'receiver_id' => $originalMessage->sender_id,
            'subject' => 'Re: ' . $originalMessage->subject,
            'content' => $request->content,
            'is_admin_reply' => true
        ]);

        return redirect()->back()->with('success', 'Reply sent successfully.');
    }
}
