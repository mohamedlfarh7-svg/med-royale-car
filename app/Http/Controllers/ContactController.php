<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    /**
     * عرض صفحة اتصل بنا للزبناء
     */
    public function create(): View
    {
        return view('contact');
    }

    /**
     * حفظ رسالة جديدة مرسلة من صفحة اتصل بنا
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'subject' => ['required', 'string', 'max:190'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        Contact::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'is_read' => false,
        ]);

        return back()->with('success', 'تم إرسال رسالتك بنجاح! سيتواصل معك فريق الوكالة في أقرب وقت.');
    }

    /**
     * عرض جميع الرسائل في لوحة الإدارة
     */
    public function index(): View
    {
        $contacts = Contact::latest()->paginate(15);
        $unreadCount = Contact::where('is_read', false)->count();

        return view('admin.contacts', compact('contacts', 'unreadCount'));
    }

    /**
     * تحديد الرسالة كمقروءة
     */
    public function markAsRead(Contact $contact): RedirectResponse
    {
        if (! $contact->is_read) {
            $contact->update(['is_read' => true]);
        }

        return back()->with('success', 'تم تحديد الرسالة كمقروءة.');
    }

    /**
     * حذف رسالة من قاعدة البيانات
     */
    public function destroy(Contact $contact): RedirectResponse
    {
        $contact->delete();

        return back()->with('success', 'تم حذف الرسالة بنجاح.');
    }
}