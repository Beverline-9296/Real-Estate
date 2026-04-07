<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $messages = $user->messages()
            ->latest()
            ->paginate(10);

        // If user is admin, show all users as recipients
        // If user is customer, show only admins as recipients
        $recipients = $user->isAdmin() 
            ? User::where('id', '!=', $user->id)->get()
            : User::admins()->where('id', '!=', $user->id)->get();

        return view('messages.index', compact('messages', 'recipients'));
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
                'is_admin_reply' => auth()->user()->isAdmin(),
            ]);

            return back()->with('success', 'Message sent successfully!');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->withErrors(['error' => 'Failed to send message. Please try again.']);
        }
    }

    public function markAsRead(Message $message)
    {
        if ($message->receiver_id !== auth()->id()) {
            abort(403);
        }

        $message->update(['is_read' => true]);
        return back()->with('success', 'Message marked as read.');
    }

    public function adminIndex()
    {
        $messages = Message::with(['sender', 'receiver'])
            ->latest()
            ->paginate(10);
            
        return view('admin.messages', compact('messages'));
    }

    public function adminReply(Request $request)
    {
        $validated = $request->validate([
            'content' => 'required|string',
            'message_id' => 'required|exists:messages,id'
        ]);

        $originalMessage = Message::findOrFail($validated['message_id']);

        try {
            Message::create([
                'sender_id' => auth()->id(),
                'receiver_id' => $originalMessage->sender_id,
                'subject' => 'Re: ' . $originalMessage->subject,
                'content' => $validated['content'],
                'is_admin_reply' => true,
            ]);

            return back()->with('success', 'Reply sent successfully!');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->withErrors(['error' => 'Failed to send reply. Please try again.']);
        }
    }
}