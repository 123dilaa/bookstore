<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class AdminContactController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!auth()->check() || !auth()->user()->is_admin) {
                abort(403, 'Unauthorized.');
            }

            return $next($request);
        });
    }

    public function index(Request $request)
    {
        $q = $request->query('q');

        $contacts = Contact::when($q, function ($query, $q) {
            $query->where('name', 'like', "%{$q}%")
                ->orWhere('email', 'like', "%{$q}%")
                ->orWhere('message', 'like', "%{$q}%");
        })->latest()->paginate(20);

        return view('admin.contacts.index', compact('contacts'));
    }

    public function destroy(Contact $contact)
    {
        $contact->delete();

        return redirect('/admin/contacts')->with('success', 'Pesan contact dihapus.');
    }
}
