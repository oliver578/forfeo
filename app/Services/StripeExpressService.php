<?php

namespace App\Services;

use Stripe\StripeClient;
use App\Models\Partner;

class StripeExpressService
{
    protected $stripe;

    public function __construct()
    {
        $this->stripe = new StripeClient(config('services.stripe.secret'));
    }

    /**
     * Crée un compte Express pour un partner
     */
    public function createExpressAccount(Partner $partner)
    {
        if ($partner->stripe_account_id) {
            return $partner->stripe_account_id; // déjà créé
        }

        $account = $this->stripe->accounts->create([
            'type' => 'express',
            'country' => 'CA', // adapter selon ton pays
            'email' => $partner->email,
            'capabilities' => [
                'transfers' => ['requested' => true],
            ],
        ]);

        $partner->stripe_account_id = $account->id;
        $partner->save();

        return $account->id;
    }

    /**
     * Crée un lien d’onboarding pour Stripe Express
     */
    public function createOnboardingLink(Partner $partner)
    {
        $accountId = $this->createExpressAccount($partner);

        $link = $this->stripe->accountLinks->create([
            'account' => $accountId,
            'refresh_url' => route('partner.onboarding.refresh'),
            'return_url' => route('partner.onboarding.success'),
            'type' => 'account_onboarding',
        ]);

        return $link->url;
    }
}