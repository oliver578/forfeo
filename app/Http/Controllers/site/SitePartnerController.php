<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\GiftCard;
use App\Models\Partner;
use Illuminate\Http\Request;

class SitePartnerController extends Controller
{
     public function index()
    {
        $partners = Partner::with('giftCards')
            ->active()
            ->whereHas('giftCards', function ($query) {
                $query->active()->notExpired()->inStock();
            })
            ->orderBy('created_at', 'desc')
            ->paginate(12);

             // Ajoutez cette ligne pour récupérer les forfaits cadeaux
        $giftCards = GiftCard::with('partner')
            ->active()
            ->partnerValidated()
            ->notExpired()
            ->inStock()
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        if ($partners->isEmpty()) {
            return redirect()->route('home')->with('error', 'No partners found with active gift cards.');
        }

        return view('site.partners.index', compact('partners', 'giftCards'));
    }

    public function show($id)
    {
        $partner = Partner::with('giftCards')
            ->active()
            ->findOrFail($id);

    $giftCards = $partner->giftCards()->paginate(3);
        return view('site.partners.show', compact('partner', 'giftCards'));
    }

}
