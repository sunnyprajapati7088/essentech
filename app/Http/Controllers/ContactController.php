<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Support\Facades\Mail;
use App\Http\Requests\StoreContactRequest;
use App\Mail\ContactAdminMail;

class ContactController extends Controller
{
    public function store(StoreContactRequest $request)
    {
        $data = $request->contactData();

        // Store in DB
        $contact = Contact::create($data);

        // Send email to Admin. The enquiry is already saved, so a mail problem is
        // logged and the customer still sees the thank-you page.
        try {
            Mail::to(config('mail.enquiries_to'))->send(new ContactAdminMail($contact));
        } catch (\Throwable $e) {
            report($e);
        }
        // Send confirmation email to User
        //Mail::to($contact->email)->send(new ContactUserMail($contact));

        return redirect()->route('contact.success');
    }
}
