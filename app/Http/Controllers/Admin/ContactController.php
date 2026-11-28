<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;

class ContactController extends Controller
{
    public function index()
    {
        Contact::where('is_read', false)->update(['is_read' => true]);
        $contacts = Contact::latest()->get();

        return view('admin.contacts', compact('contacts'));
    }

    public function destroy(Contact $contact)
    {
        $contact->delete();

        return back()->with('success', 'تم حذف الرسالة.');
    }
}
