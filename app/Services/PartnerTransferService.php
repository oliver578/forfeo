<?php

namespace App\Services;

use App\Models\Order;
use Stripe\StripeClient;
use Illuminate\Support\Facades\Log;

class PartnerTransferService
{
    protected $stripe;

    public function __construct()
    {
        $this->stripe = new StripeClient(config('services.stripe.secret'));
    }

     //* Transférer les montants aux partenaires pour une commande donnée.
  
    public function transferOrder(Order $order)
{
    // Parcourir toutes les GiftCards de la commande (avec données pivot)
    foreach ($order->giftcards()->withPivot('quantity')->get() as $giftcard) {
        $partner = $giftcard->partner;
        if (!$partner) {
            Log::warning("GiftCard #{$giftcard->id} sans partenaire associé dans la commande #{$order->id}");
            continue;
        }

        // Vérifier si le partenaire peut recevoir des transferts
        if (!$partner->stripe_account_id) {
            $this->markPending($giftcard);
            continue;
        }

        try {
            $account = $this->stripe->accounts->retrieve($partner->stripe_account_id);
            if (!$account->charges_enabled || !$account->payouts_enabled) {
                $this->markPending($giftcard);
                continue;
            }
        } catch (\Exception $e) {
            Log::error("Erreur récupération compte Stripe du partner #{$partner->id}: {$e->getMessage()}");
            $this->markPending($giftcard);
            continue;
        }

        // Calcul du montant net (utilise $giftcard->price si le prix n’est pas en pivot)
        $commissionRate = $partner->subscription?->plan?->commission_rate ?? 0.10;
        $amount = ($giftcard->price * $giftcard->pivot->quantity) * (1 - $commissionRate);

        try {
            $transfer = $this->stripe->transfers->create([
                'amount' => round($amount * 100), // en centimes
                'currency' => 'CAD',
                'destination' => $partner->stripe_account_id,
                'source_transaction' => $order->payment_intent_id ?? null,
            ]);

            // Mise à jour du pivot
            $giftcard->pivot->transfer_status = 'completed';
            $giftcard->pivot->transfer_id = $transfer->id;
            $giftcard->pivot->save();

        } catch (\Exception $e) {
            Log::error("Transfert échoué pour GiftCard #{$giftcard->id} partner #{$partner->id}: {$e->getMessage()}");
            $this->markPending($giftcard);
        }
    }
}

     //* Marque le transfert comme pending
     
    protected function markPending($giftcard)
    {
        $giftcard->pivot->transfer_status = 'pending';
        $giftcard->pivot->save();
    }
}
