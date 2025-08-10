<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\BankAccount;

class PageController extends Controller
{
    /**
     * Show the about page.
     */
    public function about()
    {
        $settings = Setting::first();
        return view('pages.about', compact('settings'));
    }

    /**
     * Show the contact page.
     */
    public function contact()
    {
        $settings = Setting::first();
        return view('pages.contact', compact('settings'));
    }

    /**
     * Handle contact form submission.
     */
    public function contactSubmit(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'subject.required' => 'Subjek wajib diisi.',
            'message.required' => 'Pesan wajib diisi.',
        ]);

        // Here you can add logic to send email or save to database
        // For now, we'll just redirect with success message
        
        return redirect()->route('contact')
            ->with('success', 'Pesan Anda telah berhasil dikirim. Kami akan merespons dalam 1-2 hari kerja.');
    }

    /**
     * Show the shipping help page.
     */
    public function shipping()
    {
        return view('pages.help.shipping');
    }

    /**
     * Show the payment help page.
     */
    public function payment()
    {
        $bankAccounts = BankAccount::all();
        return view('pages.help.payment', compact('bankAccounts'));
    }

    /**
     * Show the returns help page.
     */
    public function returns()
    {
        return view('pages.help.returns');
    }

    /**
     * Show the FAQ page.
     */
    public function faq()
    {
        return view('pages.help.faq');
    }

    /**
     * Show the privacy policy page.
     */
    public function privacy()
    {
        return view('pages.privacy');
    }

    /**
     * Show the terms of service page.
     */
    public function terms()
    {
        return view('pages.terms');
    }
}
