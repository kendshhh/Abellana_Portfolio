<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Home;

class ContactController extends Controller
{
    public function index()
    {
        $contact = Contact::first();
        $profile = Home::first();

        return view('pages.contacts', compact('contact', 'profile'));
    }
}
