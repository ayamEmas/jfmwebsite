<?php

namespace App\Http\Controllers;

use App\Mail\ContactMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        // Validate the form data
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'pnumber' => 'nullable|string|max:20',
            'message' => 'required|string|max:5000',
        ]);

        if ($validator->fails()) {
            return redirect()->route('contactus')
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Send email to your email address
            Mail::to('arif.ikhwan8400@gmail.com')->send(new ContactMail($request->all()));

            return redirect()->route('contactus')
                ->with('success', 'Terima kasih! Mesej anda telah dihantar.');
        } catch (\Exception $e) {
            // Log the actual error for debugging
            Log::error('Contact form email error: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return redirect()->route('contactus')
                ->with('error', 'Maaf, terdapat masalah semasa menghantar mesej. Jika masalah ini berlaku semula, sila hubungi kami melalui email atau nombor telefon. Error: ' . $e->getMessage())
                ->withInput();
        }
    }
}
