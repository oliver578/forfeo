<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = Order::with(['payment','client'])->where('client_id', auth('clients')->id())->paginate(10);
     
        return view('client.orders.index', compact('orders'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        if ($order->client_id !== auth('clients')->id()) {
            return redirect()->route('client.orders.index')->with('error', 'You do not have permission to delete this order.');
        }
        $order->delete();
        return redirect()->route('client.orders.index')->with('success', 'Order deleted successfully.');
    }

    public function show(Order $order)
    {
        if ($order->client_id !== auth('clients')->id()) {
            return redirect()->route('client.orders.index')->with('error', 'You do not have permission to view this order.');
        }
        return view('client.orders.show', compact('order'));
    }
}
