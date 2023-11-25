<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactPerson;

class ContactController extends Controller
{
    public function index(){
        $contacts = ContactPerson::where('status', 1)->latest()->get();
        return view('admin.pages.contacts.index', compact(
            'contacts',
        ));
    }
}
