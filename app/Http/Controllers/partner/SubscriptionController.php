<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $subscriptions = Subscription::query()->where('partner_id', auth('partners')->id())->orderByDesc('id')->paginate(10);
        return view('partner.subscriptions.index', compact('subscriptions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if(subscriptionValid(auth('partners')->user()) === false) {
            return redirect()->route('partner.subscriptions.index')->with('error', 'You must have a valid subscription to create a new one.');
        }
        return view('partner.subscriptions.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if(subscriptionValid(auth('partners')->user()) === false) {
            return redirect()->route('partner.subscriptions.index')->with('error', 'You must have a valid subscription to create a new one.');
        }
        $request->validate([
            'plan_id' => 'required|exists:plans,id',
            'type' => 'required|string|max:50',
        ]);

        $subscription = new Subscription();
        $subscription->user_id = auth('partners')->id();
        $subscription->plan_id = $request->plan_id;
        $subscription->type = $request->type;
        $subscription->save();

        return redirect()->route('partner.subscriptions.index')->with('success', 'Subscription created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Subscription $subscription)
    {
        return view('partner.subscriptions.show', compact('subscription'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Subscription $subscription)
    {
        return view('partner.subscriptions.edit', compact('subscription'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Subscription $subscription)
    {
        $request->validate([
            'plan_id' => 'required|exists:plans,id',
            'type' => 'required|string|max:50',
        ]);

        $subscription->plan_id = $request->plan_id;
        $subscription->type = $request->type;
        $subscription->save();

        return redirect()->route('partner.subscriptions.index')->with('success', 'Subscription updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Subscription $subscription)
    {
        $subscription->delete();

        return redirect()->route('partner.subscriptions.index')->with('success', 'Subscription deleted successfully.');
    }
}
