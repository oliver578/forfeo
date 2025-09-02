<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Mail\GiftCardMail;
use App\Models\Order;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Stripe\Checkout\Session;
use Stripe\Stripe;
use Illuminate\Support\Facades\Mail;
use Spatie\Browsershot\Browsershot;
use Illuminate\Support\Facades\View;
use App\Services\PartnerTransferService;
use App\Models\Partner;

class StripeController extends Controller
{

    public function checkout()
    {
        $cart = session()->get('cart', []);
        $total = array_sum(array_map(fn($item) => $item['price'] * $item['quantity'], $cart));
        Stripe::setApiKey(config('services.stripe.secret'));


        $user = Auth::user();
        $order = new Order();
        $order->ref = 'ORD-' . strtoupper(uniqid());
        $order->name = request()->name;
        $order->contact = request()->contact;
        $order->amount = $total;
        $user = auth('clients')->user();
        $order->client_id = $user ? $user->id : null;
        $order->save();

        foreach ($cart as $key => $item) {
            DB::table('giftcard_order')->insert([
                'order_id' => $order->id,
                'giftcard_id' => $key,
                'price' => $item['price'],
                'quantity' => $item['quantity'],
                'created_at' => now(),
            ]);
        }

        $session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'CAD',
                    'product_data' => [
                        'name' => request()->name,
                    ],
                    'unit_amount' => 100 * $total,
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => route('checkout.success', ['order_id' => $order->id]),
            'cancel_url' => route('checkout.cancel', ['order_id' => $order->id]),
        ]);
        return redirect($session->url);
    }

    public function success()
    {
        $order = Order::find(request()->query('order_id'));
        $order->status = 'completed';
        $order->save();
        /*
        foreach ($order->giftcards()->withPivot()->get() as $giftcard) {
            $giftcard->quantity = $giftcard->quantity - $giftcard->pivot->quantity;
            $giftcard->save();
        }*/

        $cart = session()->get('cart', []);

        foreach ($cart as $id => $item) {

            if (isset($item['data'])) {
            // Générer l'HTML
            $html = View::make('site.giftcards.templates.template1', $item['data'])->render();

                // Générer l'image PNG
                $pathPng = storage_path('app/public/giftcard-' . $item['data']['giftcard_id'] . '.png');

                // Générer l'image PNG

                Browsershot::html($html)
                    ->select('.card')
                    ->waitUntilNetworkIdle()
                    ->save($pathPng);

                // Envoyer par email
                try {
                    Mail::to($item['data']['recipient_email'])
                        //->cc($item['data']['sender_email'])
                        ->send(new GiftCardMail($item['data'], $pathPng));
                } catch (Exception $e) {
                }
                // Supprimer le fichier temporaire
                if (file_exists($pathPng)) {
                    unlink($pathPng);
                }
            }
        }
        session()->forget('cart');
        return view('site.checkout.success', compact('order'));
    }

    public function cancel()
    {
        $order = Order::find(request()->query('order_id'));
        if ($order) {
            $order->status = 'cancelled';
            $order->save();
        }
        return view('site.checkout.cancel', compact('order'));
    }
}
