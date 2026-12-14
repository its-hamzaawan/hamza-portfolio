<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;

class ContactController extends Controller
{
    /**
     * Stores a message from the contact form and sends the visitor back
     * with a success flash that the Vue form shows.
     */
    public function store(ContactRequest $request): RedirectResponse
    {
        ContactMessage::create($request->validated());

        return back()->with('success', 'Thanks! Your message has been sent. I will get back to you soon.');
    }
}
