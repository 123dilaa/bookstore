<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
    public function show()
    {
        return view('contact');
    }

    public function store(Request $request)
    {
        $data = $request->validate(['name'=>'required','email'=>'required|email','message'=>'required']);
        Contact::create($data);
        return redirect()->back()->with('success','Pesan terkirim ke Admin');
    }
}
