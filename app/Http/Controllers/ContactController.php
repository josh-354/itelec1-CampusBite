<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    /**
     * Display the Contact Us page.
     */
    public function show()
    {
        return view('pages.contact');
    }

    /**
     * Store a validated contact inquiry.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|min:2|max:100',
            'email' => 'required|email|max:150',
            'subject' => 'required|string|min:3|max:150',
            'message' => 'required|string|min:10|max:2000',
        ], [
            'name.required' => 'Please provide your full name.',
            'email.required' => 'A valid school or personal email address is required.',
            'subject.required' => 'Please enter the subject of your message.',
            'message.required' => 'Please write your message or inquiry.',
            'message.min' => 'Your message must be at least 10 characters long.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('contact')
                ->withErrors($validator)
                ->withInput();
        }

        ContactMessage::create($validator->validated());

        return redirect()->route('contact')
            ->with('success', 'Daghang Salamat! Your inquiry has been sent successfully to Kusina Ni Juan. We will respond promptly.');
    }
}
