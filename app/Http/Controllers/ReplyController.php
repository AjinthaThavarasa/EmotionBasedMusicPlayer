<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactReplyMail;

class ReplyController extends Controller
{
    // Show feedback table
    public function feedbackindex()
    {
        $contacts = Contact::latest()->get();
        return view('layouts.Admin.feedback', compact('contacts'));
    }

    // Show reply form
    public function reply($id)
    {
        $contact = Contact::findOrFail($id);
        return view('layouts.Admin.contact_reply', compact('contact'));
    }

    // Send reply email
    public function sendReply(Request $request, $id)
    {
        $request->validate([
            'reply_message' => 'required|string|max:1000',
        ]);

        $contact = Contact::findOrFail($id);

        // Send email to customer
        Mail::to($contact->email)->send(new ContactReplyMail($contact, $request->reply_message));

        return redirect()->route('feedbacktabel')
            ->with('success', 'Reply sent successfully!');
    }
}