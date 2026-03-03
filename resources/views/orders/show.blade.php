<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dettaglio Ordine #{{ $order->order_number }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if(session('success')) <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">{{ session('success') }}</div> @endif
            @if(session('error')) <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">{{ session('error') }}</div> @endif

            <div class="bg-white shadow sm:rounded-lg p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="text-lg font-medium text-gray-900">Informazioni Ordine</h3>
                        <p class="mt-1 text-sm text-gray-600">Stato attuale: <strong>{{ strtoupper($order->status) }}</strong></p>
                        <p class="text-sm text-gray-600">Totale: €{{ number_format($order->total_amount, 2) }}</p>
                    </div>
                    <div>
                        <h3 class="text-lg font-medium text-gray-900">Cliente</h3>
                        <p class="mt-1 text-sm text-gray-600">Nome: {{ $order->client->name ?? 'N/D' }}</p>
                        <p class="text-sm text-gray-600">Email: {{ $order->client->email ?? 'N/D' }}</p>
                    </div>
                </div>

                <hr class="my-6">

                <h3 class="text-lg font-medium text-gray-900 mb-4">Cambia Stato</h3>
                
                @if(in_array($order->status, ['completato', 'annullato']))
                    <p class="text-red-500 font-bold italic">L'ordine è chiuso e non può più essere modificato.</p>
                @else
                    <div class="flex flex-wrap gap-4">
                        @foreach(['in_lavorazione', 'completato', 'annullato'] as $possibleStatus)
                            @if($order->canUpdateStatus($possibleStatus))
                                <form action="{{ route('orders.updateStatus', $order) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="{{ $possibleStatus }}">
                                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-white uppercase tracking-widest hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                        Passa a {{ str_replace('_', ' ', $possibleStatus) }}
                                    </button>
                                </form>
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>
            
            <div class="mt-6">
                <a href="{{ route('dashboard') }}" class="text-gray-600 hover:underline">&larr; Torna alla lista</a>
            </div>
        </div>
    </div>
</x-app-layout>