<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('user.contact');
    }
    public function send(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'mobile' => 'required|string|max:10',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:1000',
        ]);

        // Send the email
        try {
            $adminEmail = env('ADMIN_NOTIFICATION_EMAIL', 'support@capitaltaxplus.com');
            \Illuminate\Support\Facades\Mail::to($adminEmail)->send(new \App\Mail\ContactMail($validated));
        } catch (\Exception $e) {
            \Log::error('Failed to send contact mail: ' . $e->getMessage());
        }

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Your message has been sent successfully!']);
        }

        return back()->with('success', 'Your message has been sent successfully!');
    }
}
