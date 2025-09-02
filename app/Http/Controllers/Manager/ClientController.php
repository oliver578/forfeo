<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        
        $clients = Client::latest()->where('sponsor_id', auth('managers')->id())->paginate(10);
        return view('manager.clients.index', compact('clients'));
    }

    
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('manager.clients.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'password' => 'required|string|min:8|confirmed',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:20480',
        ]);

        $client = new Client();
        $client->name = $request->name;
        $client->email = $request->email;
        $client->phone = $request->phone;
        $client->address = $request->address;
        $client->password = bcrypt('password');
        $client->save();
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('clients', 's3');
            $client->image = $imagePath;
            $client->save();
        }
        return redirect()->route('manager.clients.index')->with('success', 'client created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Client $client)
    {
        return view('manager.clients.show', compact('client'));
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Client $client)
    {
        // Check if the client exists
        if (!$client) {
            return redirect()->route('manager.clients.index')->with('error', 'client not found.');
        }

        return view('manager.clients.edit', compact('client'));
    }
    
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Client $client)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:20480',
        ]);

        $client->name = $request->name;
        $client->email = $request->email;
        $client->phone = $request->phone;
        $client->address = $request->address;
        $client->save();

        if ($request->hasFile('image')) {
            if ($client->image) {
                Storage::disk('s3')->delete($client->image);
            }
            $imagePath = $request->file('image')->store('clients', 's3');
            $client->image = $imagePath;
            $client->save();
        }
        return redirect()->route('manager.clients.index')->with('success', 'client updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Client $client)
    {
        
        if (!$client) {
            return redirect()->route('manager.clients.index')->with('error', 'client not found.');
        }

        $client->delete();

        return redirect()->route('manager.clients.index')->with('success', 'client deleted successfully.');
    }

    /**
     * Affiche toutes les commandes du client.
     * @return \Illuminate\View\View
     */
    public function myOrders()
    {
        $orders = Auth::user()->orders()->latest()->paginate(10); // Pagination pour toutes les commandes
        return view('client.manager.orders', compact('orders'));
    }

}
