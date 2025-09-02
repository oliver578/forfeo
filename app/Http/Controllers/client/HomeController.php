<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;

use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\Client;
use Illuminate\Http\Request;


class HomeController extends Controller
{
  public function index()
{
    $clientId = auth('clients')->id();

    $orders = Order::with('client')
        ->where('client_id', $clientId)
        ->orderBy('created_at', 'desc')
        ->limit(10)
        ->get();

    return view('client.index', compact('orders'));
}
  public function showProfile()
{
    $clientId = auth('clients')->id();
    $client = Client::findOrFail($clientId);
    return view('client.edit', compact('client'));
}
  public function update(Request $request)
{
    $clientId = auth('clients')->id();
    $client = Client::findOrFail($clientId);

    $client->update($request->all());

    return redirect()->route('client.index')->with('success', 'Profile updated successfully.');

}
}