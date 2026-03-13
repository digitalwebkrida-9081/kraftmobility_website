<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\ContactFormMail;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'company_name' => 'nullable|string|max:255',
            'country' => 'required|string|max:255',
            'requirement' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->to(url()->previous() . '#contact-form')
                        ->withErrors($validator)
                        ->withInput();
        }

        $validatedData = $validator->validated();

        // Merge country code and phone number
        if ($request->has('country_code')) {
            $validatedData['phone'] = $request->country_code . ' ' . $validatedData['phone'];
        }

        Contact::create($validatedData);

        // Send email notification asynchronously
        defer(function () use ($validatedData) {
            try {
                $adminEmail = env('MAIL_TO_ADDRESS', 'info@kraftmobility.com');
                Mail::to($adminEmail)->send(new ContactFormMail($validatedData));
            } catch (\Exception $e) {
                Log::error('Contact form email failed to send: ' . $e->getMessage());
            }
        });

        return redirect()->to(url()->previous() . '#contact-form')->with('success', 'Your message has been sent successfully!');
    }
}
