<?php

namespace App\Http\Controllers;

use App\Models\Client;

class ClientController extends Controller
{
    public function destroy(Client $client) 
    {
        $client->delete();
        return response()->json(['message' => 'Cliente eliminato']);
    }
}
