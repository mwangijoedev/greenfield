<?php

namespace App\Http\Controllers;

use App\Mail\ContactFormSubmitted;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;

class ContactController extends Controller
{
public function submit(Request $request)
{
    $data = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email',
        'message' => 'required|string',
    ]);
    ContactMessage::create($data);

    Mail::to('info@glowbywangui.com')->send(new ContactFormSubmitted($data));

    return back()->with('success', 'Your message has been sent!');
}
}
