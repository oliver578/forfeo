<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;

use App\Models\GiftCard;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GiftCardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = Order::query()->where('client_id', auth('clients')->id())->paginate(10);
        $giftcards = collect();
        foreach ($orders as $order) {
            $order->load('giftcards');
            $giftcards = $giftcards->merge($order->giftcards);
        }
        return view('client.giftcards.index', compact('giftcards'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('client.giftcards.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'old_price' => 'required|numeric|min:0',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:20480',
            'quantity' => 'required|integer|min:0'
        ]);

        $giftcard = new GiftCard();
        $giftcard->title = $request->title;
        $giftcard->description = $request->description;
        $giftcard->old_price = $request->old_price;
        $giftcard->price = $request->price;
        $giftcard->quantity = $request->quantity;
        $giftcard->expires_at = $request->expires_at;
        $giftcard->is_active = $request->is_active ?? false;
        $giftcard->document_id = $request->document_id;
        $giftcard->save();

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('giftcards', 's3');
            $giftcard->image = $imagePath;
            $giftcard->save();
        }
        return redirect()->route('client.giftcards.index')->with('success', 'Gift Card created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(GiftCard $giftcard)
    {
        return view('client.giftcards.show', compact('giftcard'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(GiftCard $giftcard) {
        return view('client.giftcards.edit', compact('giftcard'));
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, GiftCard $giftcard)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'old_price' => 'required|numeric|min:0',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:20480',
            'quantity' => 'required|integer|min:0'
        ]);

        $giftcard->title = $request->title;
        $giftcard->description = $request->description;
        $giftcard->old_price = $request->old_price;
        $giftcard->price = $request->price;
        $giftcard->quantity = $request->quantity;
        $giftcard->expires_at = $request->expires_at;
        $giftcard->is_active = $request->is_active ?? false;
        $giftcard->document_id = $request->document_id;  
        $giftcard->save();

        if ($request->hasFile('image')) {
            if ($giftcard->image) {
                Storage::disk('s3')->delete($giftcard->image);
            }
            $imagePath = $request->file('image')->store('giftcards', 's3');
            $giftcard->image = $imagePath;
            $giftcard->save();
        }
        return redirect()->route('client.giftcards.index')->with('success', 'Gift Card updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(GiftCard $giftcard)
    {
        $giftcard->delete();
        return redirect()->route('client.giftcards.index')->with('success', 'Gift Card deleted successfully.');
    }
}
