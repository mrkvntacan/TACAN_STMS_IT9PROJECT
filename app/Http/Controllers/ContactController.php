<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'subject' => 'required|string|max:150',
            'message' => 'required|string|max:1000',
        ]);

        ContactMessage::create([
            'user_id' => auth()->id(),
            'subject' => $request->subject,
            'message' => $request->message,
        ]);

        return redirect()->route('teams.index')->with('success', 'Your message has been sent to the admin!');
    }

    public function index(): View
    {
        $messages = ContactMessage::with('user')->latest()->get();

        // Mark all as read when admin opens inbox
        ContactMessage::where('is_read', false)->update(['is_read' => true]);

        return view('admin.inbox', compact('messages'));
    }

    public function destroy(ContactMessage $message): RedirectResponse
    {
        $message->delete();
        return redirect()->route('admin.inbox')->with('success', 'Message deleted.');
    }
}
