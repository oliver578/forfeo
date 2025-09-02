<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\GiftCard;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = Order::with(['client', 'payment'])
            ->whereHas('giftcards.partner', function ($query) {
                $query->where('id', auth('partners')->id());
            })
            ->paginate(10);
        return view('partner.orders.index', compact('orders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clients = Client::all();
        return view('partner.orders.create', compact('clients'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50',
            'contact' => 'required|string|max:50',
            'address' => 'required|string|max:191',
        ]);

        $order = new Order();
        $order->name = $request->name;
        $order->contact = $request->contact;
        $order->address = $request->address;
         $order->client_id = auth('clients')->id();
        $order->save();

        return redirect()->route('partner.orders.index')->with('success', 'Order created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        return view('partner.orders.show', compact('order'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order)
    {
        $order = Order::with(['client', 'payment'])->findOrFail($order->id);
        $clients = Client::all();
        return view('partner.orders.edit', compact('order', 'clients'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
        $request->validate([
            'name' => 'required|string|max:50',
            'contact' => 'required|string|max:50',
            'address' => 'required|string|max:191',
            'client_id' => 'exists:clients,id',
        ]);

        $order->name = $request->name;
        $order->contact = $request->contact;
        $order->address = $request->address;
        $order->client_id = $request->client_id;
        $order->save();

        return redirect()->route('partner.orders.index')->with('success', 'Order updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        //
    }
}
