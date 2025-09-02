<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Stripe\Stripe;
use Stripe\Checkout\Session;
use App\Models\Plan;


class SubscriptionController extends Controller
{
  public function checkout(Request $request, $planId)
{
    $plan = Plan::findOrFail($planId);

    $user = $request->user('partners');

    if (!$user) {
        return redirect()->route('login')->with('error', 'Vous devez être connecté en tant que partenaire pour vous abonner.');
    }

    if (!$plan->stripe_price_id) {
        abort(400, 'Ce plan n\'a pas de configuration de paiement valide');
    }
    // Cette ligne doit appeler la méthode sur l'objet $user
    return $user->newSubscription('default', $plan->stripe_price_id)
        ->trialDays(5)
        ->allowPromotionCodes()
        ->checkout([
            'success_url' => route('subscription.success'),
            'cancel_url' => route('subscription.cancel'),
        ]);
}

 public function success(Request $request)
    {
        return view('site.subscription.success');
    }

    public function cancel(Request $request)
    {
        return view('site.subscription.cancel');
    }
}
