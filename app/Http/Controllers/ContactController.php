<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function showForm()
    {
        return view('contact');
    }

    public function submitForm(Request $request)
    {
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        
        $contact = Contact::create([
            'name' => $request->name,
            'email' => $request->email,
            'subject' => $request->subject,
            'message' => $request->message,
        ]);

        // Send confirmation email
        Mail::send('layouts.Admin.contact_confirmation', ['contact' => $contact], function($mail) use ($contact) {
            $mail->to($contact->email, $contact->name)
                 ->subject('We Received Your Message!');
        });

        return back()->with('success', 'Your message has been sent! We will contact you soon.');
    }
    
     
}
