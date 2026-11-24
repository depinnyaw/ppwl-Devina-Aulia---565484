<?php

namespace App\Http\Controllers;

use App\Models\Contact;

class ContactAdminController extends Controller
{
    public function index()
    {
        $contacts = Contact::latest()
            ->paginate(10);

        return view('post.contacts.index', compact('contacts'));
    }

    public function show($id)
    {
        $contact = Contact::findOrFail($id);

        $contact->update([
            'is_read' => true,
        ]);

        return view('post.contacts.show', compact('contact'));
    }
}