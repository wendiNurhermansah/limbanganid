<?php

namespace App\Http\Controllers;

use App\Models\Post;

class PageController extends Controller
{
    public function about()
    {
        return view('frontend.about');
    }

    public function contact()
    {
        return view('frontend.contact');
    }

    public function sendContact()
    {
        $validated = request()->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'subject' => 'required|string',
            'message' => 'required|string',
        ]);

        // Send email or store in database
        // For now, just redirect with success message

        return redirect()->back()->with('success', 'Pesan Anda berhasil dikirim!');
    }
}
