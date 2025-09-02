<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSubscriptionIsActive
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
{
    $user = $request->user('partners');

    if (!$user || !$user->subscribed('default')) {
       return redirect()->route('partner.subscription.required')
            ->with('error', 'Votre abonnement est inactif.');
    }
     dd('Middleware personnalisé exécuté');
    return $next($request);
}

}
