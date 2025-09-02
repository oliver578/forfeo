<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Mail\ContactMail;
use App\Models\Category;
use App\Models\GiftCard;
use App\Models\Partner;
use App\Models\City;
use App\Models\Contact;
use App\Models\Faq;
use App\Models\NewsLetter;
use App\Models\Parameter;
use App\Models\Plan;
use App\Models\Testimony;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SiteController extends Controller
{
    public function index()
    {
        $giftCards = GiftCard::query()
            ->partnerValidated()
            ->notExpired()
            ->inStock()
            ->orderByDesc('id')
            ->take(6)
            ->get();

        $categories = Category::all();
        $cities = City::all();
        $faqs = Faq::all();

        $partners = Partner::with('giftCards')
            ->withCount(['giftCards as filtered_gift_cards_count' => function ($query) {
                $query->active()->notExpired()->inStock();
            }])
            ->whereHas('giftCards', function ($query) {
                $query->active()->notExpired()->inStock();
            })
            ->active()
            ->orderByDesc('filtered_gift_cards_count') // trie par le plus grand nombre de cartes
            ->limit(12)
            ->get();

        $testimonies = Testimony::all();
        // active route (couleur de la navbar dans le site)
        $activeLink = 'home';

        return view('site.index', compact('activeLink', 'giftCards', 'categories', 'partners', 'faqs', 'testimonies'));
    }

    public function howitsworks()
    {
        $activeLink = 'howitsworks';
        return view('site.howitwork', compact('activeLink'));
    }

    public function forCompanies()
    {
        $plans = Plan::all();
        $activeLink = 'forCompanies';
        return view('site.forCompanies', compact('plans', 'activeLink'));
    }

    public function about()
    {
        $activeLink = 'about';
        $parameter = Parameter::query()->first();
        $about = $parameter->about_text;
        return view('site.about', compact('about', 'activeLink'));
    }

    public function terms()
    {
        $activeLink = 'terms';
        $parameter = Parameter::query()->first();
        $terms = $parameter->terms_text;
        return view('site.terms', compact('terms', 'activeLink'));
    }

    public function privacy()
    {
        $parameter = Parameter::query()->first();
        $privacy = $parameter->privacy_text;
        $activeLink = 'privacy';
        return view('site.privacy', compact('privacy', 'activeLink'));
    }

    public function contact()
    {
        $activeLink = 'contact';
        $parameter = Parameter::query()->first();
        return view('site.contact', compact('activeLink', 'parameter'));
    }

    public function sendContact(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);
        try {

            $contact = new Contact();
            $contact->name = $validatedData['name'];
            $contact->email = $validatedData['email'];
            $contact->phone = $validatedData['phone'];
            $contact->subject = $validatedData['subject'];
            $contact->message = $validatedData['message'];
            $contact->save();

            // Envoyer l'email de confirmation à l'utilisateur
            Mail::to($contact->email)->send(new ContactMail($contact));

            // Optionnel : Envoyer une notification à l'admin
            // Mail::to('admin@votre-site.com')->send(new AdminContactNotification($contactMessage));

            return redirect()->route('contact')->with('success', 'Votre message a été envoyé avec succès ! Vous recevrez une confirmation par email.');
        } catch (\Exception $e) {
            dd($e->getMessage());
            // En cas d'erreur, log l'erreur et retourner un message d'erreur
            Log::error('Erreur lors de l\'envoi du message de contact : ' . $e->getMessage());

            return redirect()->route('contact')->with('error', 'Une erreur est survenue lors de l\'envoi de votre message. Veuillez réessayer.');
        }
    }

    public function saveNewsLetters(Request $request)
    {
        $validatedData = $request->validate([
            'email' => 'required|email|max:255',
        ]);
        try {
            $exist = NewsLetter::query()->where('email', $validatedData['email'])->first();
            if (!$exist) {
                $nl = new NewsLetter();
                $nl->email = $validatedData['email'];
                $nl->save();
            }
            return redirect()->back()->with('success', 'Votre courriel a été enregistré avec succès ! Vous recevrez une confirmation par email.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Une erreur est survenue lors de l\'enregistrement de l\'adresse courriel. Veuillez réessayer.');
        }
    }

    public function search(Request $request)
    {
        $query = $request->get('q', '');

        // Minimum 1 caractère pour déclencher la recherche
        if (strlen($query) < 1) {
            return response()->json([]);
        }

        // Recherche des villes qui commencent par la lettre tapée
        $cities = City::where('name', 'LIKE', $query . '%')
            ->orderBy('name')
            ->limit(10) // Limiter à 10 résultats
            ->get(['id', 'name']);

        // Retourner les résultats en JSON
        return response()->json($cities); // pas besoin de pluck

    }
}
