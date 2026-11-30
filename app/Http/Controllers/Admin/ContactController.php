<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Newsletter;
use Illuminate\Http\Request;


class ContactController extends Controller
{
    public function create()
    {
        return view('public.contact');
    }

    public function store(Request $request)
    {
        // 🛡️ Anti-spam honeypot
        if ($request->filled('website')) {
            abort(403);
        }

        // 🛡️ Anti-bot timing
        if (time() - (int) $request->form_time < 5) {
            abort(403);
        }

        $data = $request->validate([
            'nom'          => 'required|string|max:255',
            'email'        => 'required|email|max:255',
            'telephone'    => 'nullable|string|max:20',
            'sujet'        => 'required|string|max:255',
            'message'      => 'required|string|min:10',
            'piece_jointe' => 'nullable|file|mimes:jpg,jpeg,gif,webp,zip,rar,7z,txt,xls,xlsx,ppt,pptx,doc,docx,png,pdf|max:10240',
        ]);

        $path = null;

        if ($request->hasFile('piece_jointe')) {
            $path = $request->file('piece_jointe')
                            ->store('contacts', 'public');
        }

        Contact::create([
            'nom'          => $data['nom'],
            'email'        => $data['email'],
            'telephone'    => $data['telephone'] ?? null,
            'sujet'        => $data['sujet'],
            'message'      => $data['message'],
            'piece_jointe' => $path,
            'ip'           => $request->ip(),
            'lu'           => false,
        ]);

        return back()->with('success', 'Votre message a été envoyé avec succès.');
    }

    public function index()
    {
        $contacts = Contact::latest()->paginate(12);
        return view('admin.contacts.index', compact('contacts'));
    }

    public function show(Contact $contact)
    {
        if (!$contact->lu) {
            $contact->update(['lu' => true]);
        }

        return view('admin.contacts.show', compact('contact'));
    }

    public function destroy(Contact $contact)
    {
        if ($contact->piece_jointe) {
            \Storage::disk('public')->delete($contact->piece_jointe);
        }

        $contact->delete();

        return back()->with('success', 'Message supprimé avec succès.');
    }
}
