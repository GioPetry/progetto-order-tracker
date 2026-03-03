<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Client;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'order_number' => 'required|unique:orders',
            'order_date' => 'required|date',
            'total_amount' => 'required|numeric|min:0',
        ]);

        $validated['status'] = Order::STATUS_PENDING;

        return Order::create($validated);
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:' . implode(',', Order::POSSIBLE_STATUSES)
        ]);

        if (!$order->canUpdateStatus($request->status)) {
            return response()->json([
                'error' => 'Cambio di stato non consentito o ordine chiuso.'
            ], 422);
        }

        $order->update(['status' => $request->status]);
        return $order;
    }

    // Visualizza ordini di un cliente specifico
    public function clientOrders(Client $client)
    {
        return $client->orders;
    }
}