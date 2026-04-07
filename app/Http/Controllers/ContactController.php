<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
class ContactController extends Controller
{
    public function show()
    {
        return view('contact');
    }

    public function submit(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'message' => 'required|min:10',
        ]);

        // Example: Send an email (configure mail in .env)
        Mail::raw($request->message, function ($mail) use ($request) {
            $mail->to('your-email@example.com') // Change this to your email
                ->from($request->email, $request->name)
                ->subject('New Contact Form Submission');
        });

        return back()->with('success', 'Message sent successfully!');
    }
}
