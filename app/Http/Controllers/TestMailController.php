<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Mail;
use App\Mail\TestMail;

class TestMailController extends Controller
{
    public function send()
    {
        Mail::to('ton.email@mailtrap.io')->send(new TestMail());

        return "Email envoyé avec succès";
    }
}
