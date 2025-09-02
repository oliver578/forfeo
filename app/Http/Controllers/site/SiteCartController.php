<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\GiftCard;
use Illuminate\Http\Request;

class SiteCartController extends Controller

{
     public function index()
    {
        $cart = session()->get('cart', []);
        $total = array_sum(array_map(fn($item) => $item['price'] * $item['quantity'], $cart));
        return view('site.cart.index', compact('cart', 'total'));
    }

    
    public function add($id)
    {

        $giftcard = Giftcard::findOrFail($id);

        // Vérifier la disponibilité en stock
        if ($giftcard->quantity <= 0) {
            return redirect()->back()->withErrors('Cette forfait cadeau n\'est pas disponible.');
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$giftcard->id])) {
            $cart[$giftcard->id]['quantity'] += 1;
        } else {
            $cart[$giftcard->id] = [
                "title" => $giftcard->title,
                "price" => $giftcard->price,
                "quantity" => 1,
                "image" => $giftcard->image,
                "expires_at" => $giftcard->expires_at,
            ];
        }


        session(['cart' => $cart]);
        return redirect()->back()->with('success', 'forfait cadeau ajoutée au panier');
    }

    // Mettre à jour la quantité
    public function update(Request $request, $id)
    {
        $cart = session()->get('cart', []);
        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = max(1, $request->quantity);
            session(['cart' => $cart]);
        }
        return redirect()->route('cart.index');
    }


    public function destroy($id)
    {
        $cart = session()->get('cart', []);
        unset($cart[$id]);
        session(['cart' => $cart]);
        return back()->with('success', 'forfait cadeau supprimée du panier');
    }

    
    public function empty()
    {
        session()->forget('cart');
        return redirect()->route('home')->with('success', 'Le panier a été vidé');
    }
}
