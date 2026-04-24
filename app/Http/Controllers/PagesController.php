<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PagesController extends Controller
{
    public function about()
    {
        return view('pages.about');
    }

    public function contact()
    {
        return view('contact');
    }

    public function help()
    {
        return view('aide');
    }

    public function privacy()
    {
        return view('confidentialite');
    }

    public function sendContactMessage(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:1000',
        ]);

        // Pour l'instant, on affiche juste un message de succès
        // Plus tard, vous pourrez envoyer un email ici

        return back()->with('success', 'Votre message a été envoyé avec succès ! Nous vous répondrons rapidement.');
    }
}