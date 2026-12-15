<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class InquiryController extends Controller
{
    public function submit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'message' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'message' => $request->message,
        ];

        try {
            Mail::send('emails.inquiry', $data, function ($mail) use ($request) {
                $mail->to('sumiramsairealtors2@gmail.com')
                    ->subject('New Inquiry Received (Dholera) - The Hanudharaa')
                    ->replyTo($request->email, $request->name);
            });

            return back()->with('success', 'Thank you! Inquiry submitted successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Sorry! Email could not be sent. Please try again.');
        }
    }
}
