<?php
namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        return Contact::where('user_id', Auth::id())
            ->orderBy('nome')
            ->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:100',
            'cognome' => 'nullable|string|max:100',
            'telefono' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100',
            'azienda' => 'nullable|string|max:100',
            'note' => 'nullable|string|max:500',
        ]);

        $contact = Contact::create(array_merge(
            $request->only('nome', 'cognome', 'telefono', 'email', 'azienda', 'note'),
            ['user_id' => Auth::id()]
        ));

        return response()->json(['success' => true, 'contact' => $contact]);
    }

    public function update(Request $request, Contact $contact)
    {
        if ($contact->user_id !== Auth::id()) return response()->json(['message' => 'Non autorizzato'], 403);

        $contact->update($request->only('nome', 'cognome', 'telefono', 'email', 'azienda', 'note'));
        return response()->json(['success' => true, 'contact' => $contact]);
    }

    public function destroy(Contact $contact)
    {
        if ($contact->user_id !== Auth::id()) return response()->json(['message' => 'Non autorizzato'], 403);

        $contact->delete();
        return response()->json(['success' => true]);
    }
}
