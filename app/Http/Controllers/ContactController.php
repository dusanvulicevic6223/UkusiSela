<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Contact;

class ContactController extends BaseController
{
    public function store(ContactRequest $request)
    {
        $validatedData = $request->validated();

        Contact::create($validatedData);

        return redirect()->back()->with('success', 'Vaša poruka je uspešno sačuvana u bazi!');
    }
}
