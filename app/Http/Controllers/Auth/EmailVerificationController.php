<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;

class EmailVerificationController extends Controller
{
    public function notice()
    {
        return view('auth.verify-email');
    }

    public function verify(Request $request, $id, $hash)
    {
        $user = $request->user();
        if (
            $user && hash_equals((string)$user->getKey(), (string) $id)
            && hash_equals(sha1($user->getEmailForVerification()), $hash)
        ) {
            if (!$user->hasVerifiedEmail()) {
                $user->markEmailAsVerified();
            }
            return redirect()->route('login')->with('success', 'Votre adresse e-mail a été vérifiée avec succès.');
        }

        return view('auth.verify-email')->with('error', 'La vérification de l\'email a échoué.');

    }

    public function resend(Request $request)
    {
        $user = $request->user();

        if ($user) {
            $user->sendEmailVerificationNotification();
            return back()->with('success', 'Un nouveau lien de vérification a été envoyé.');
        }

        return redirect()->route('login');
    }
}
