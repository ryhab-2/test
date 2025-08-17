<?php

namespace App\Http\Controllers;

use App\Models\Volunteer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function show()
    {
        return view('contact');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'message' => 'required|string',
        ]);

        // Create volunteer record
        $volunteer = Volunteer::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'message' => $request->message,
            'status' => 'pending',
        ]);

        // Send email notification
        Mail::raw("New volunteer application from {$request->name} ({$request->email})", function ($message) {
            $message->to(config('mail.from.address'))
                ->subject('New Volunteer Application');
        });

        return redirect()->back()->with('success', 'Thank you for your interest! We will contact you soon.');
    }
}
