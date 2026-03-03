<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    public function show(Order $order)
    {
        $order->load('client');
        return view('orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate(['status' => 'required']);

        if (!$order->canUpdateStatus($request->status)) {
            return back()->with('error', 'Cambio di stato non consentito.');
        }

        $order->update(['status' => $request->status]);

        return redirect()->route('orders.show', $order)->with('success', 'Stato aggiornato!');
    }

}
